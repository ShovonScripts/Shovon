function bufferToBase64Url(buffer: ArrayBuffer): string {
    const bytes = new Uint8Array(buffer);
    let binary = '';
    for (let i = 0; i < bytes.byteLength; i++) {
        binary += String.fromCharCode(bytes[i]);
    }
    return btoa(binary).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
}

function base64UrlToBuffer(value: string): ArrayBuffer {
    const base64 = value.replace(/-/g, '+').replace(/_/g, '/');
    const padLength = (4 - (base64.length % 4)) % 4;
    const padded = base64 + '='.repeat(padLength);
    const binary = atob(padded);
    const bytes = new Uint8Array(binary.length);
    for (let i = 0; i < binary.length; i++) {
        bytes[i] = binary.charCodeAt(i);
    }
    return bytes.buffer;
}

function getXsrfToken(): string {
    const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);
    return match ? decodeURIComponent(match[1]) : '';
}

export function isWebAuthnSupported(): boolean {
    return typeof window !== 'undefined' && typeof window.PublicKeyCredential !== 'undefined' && typeof navigator.credentials !== 'undefined';
}

interface RawDescriptor {
    type: PublicKeyCredentialType;
    id: string;
    transports?: AuthenticatorTransport[];
}

interface RawCreationOptions {
    challenge: string;
    rp: PublicKeyCredentialRpEntity;
    user: {
        id: string;
        name: string;
        displayName: string;
    };
    pubKeyCredParams: PublicKeyCredentialParameters[];
    timeout?: number;
    excludeCredentials?: RawDescriptor[];
    authenticatorSelection?: AuthenticatorSelectionCriteria;
    attestation?: AttestationConveyancePreference;
}

interface RawRequestOptions {
    challenge: string;
    timeout?: number;
    rpId?: string;
    allowCredentials?: RawDescriptor[];
    userVerification?: UserVerificationRequirement;
}

async function fetchJsonWithSession(url: string): Promise<{ status: number; data: Record<string, unknown> }> {
    const res = await fetch(url, {
        headers: {
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
        credentials: 'same-origin',
    });

    let data: Record<string, unknown> = {};
    try {
        data = (await res.json()) as Record<string, unknown>;
    } catch {
        data = {};
    }

    return { status: res.status, data };
}

export class PasswordConfirmationRequiredError extends Error {
    constructor() {
        super('Password confirmation is required before registering a passkey.');
        this.name = 'PasswordConfirmationRequiredError';
    }
}

export async function registerPasskey(name: string): Promise<void> {
    if (!isWebAuthnSupported()) {
        throw new Error('This browser does not support WebAuthn passkeys.');
    }

    const optRes = await fetchJsonWithSession(route('passkey.registration-options'));
    if (optRes.status === 423) {
        throw new PasswordConfirmationRequiredError();
    }
    if (optRes.status < 200 || optRes.status >= 300 || !optRes.data.options) {
        throw new Error((optRes.data.message as string) || 'Unable to start passkey registration.');
    }

    const raw = optRes.data.options as RawCreationOptions;
    const publicKey: PublicKeyCredentialCreationOptions = {
        challenge: base64UrlToBuffer(raw.challenge),
        rp: raw.rp,
        user: {
            id: base64UrlToBuffer(raw.user.id),
            name: raw.user.name,
            displayName: raw.user.displayName,
        },
        pubKeyCredParams: raw.pubKeyCredParams,
        timeout: raw.timeout,
        attestation: raw.attestation,
        authenticatorSelection: raw.authenticatorSelection,
        excludeCredentials: (raw.excludeCredentials ?? []).map((item) => ({
            type: item.type,
            id: base64UrlToBuffer(item.id),
            transports: item.transports,
        })),
    };

    const credential = (await navigator.credentials.create({ publicKey })) as PublicKeyCredential | null;
    if (!credential) {
        throw new Error('Passkey creation was cancelled.');
    }

    const response = credential.response as AuthenticatorAttestationResponse;
    const payload = {
        name,
        credential: {
            id: credential.id,
            rawId: bufferToBase64Url(credential.rawId),
            type: credential.type,
            authenticatorAttachment: credential.authenticatorAttachment ?? undefined,
            response: {
                clientDataJSON: bufferToBase64Url(response.clientDataJSON),
                attestationObject: bufferToBase64Url(response.attestationObject),
                transports: typeof response.getTransports === 'function' ? response.getTransports() : undefined,
            },
        },
    };

    const storeRes = await fetch(route('passkey.store'), {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-XSRF-TOKEN': getXsrfToken(),
        },
        body: JSON.stringify(payload),
    });

    if (storeRes.status === 423) {
        throw new PasswordConfirmationRequiredError();
    }

    if (!storeRes.ok) {
        let message = 'Unable to save passkey.';
        try {
            const body = (await storeRes.json()) as { message?: string };
            if (body.message) message = body.message;
        } catch {
            // Keep default message.
        }
        throw new Error(message);
    }
}

export async function authenticateWithPasskey(remember: boolean): Promise<string> {
    if (!isWebAuthnSupported()) {
        throw new Error('This browser does not support WebAuthn passkeys.');
    }

    const optRes = await fetchJsonWithSession(route('passkey.login-options'));
    if (optRes.status < 200 || optRes.status >= 300 || !optRes.data.options) {
        throw new Error((optRes.data.message as string) || 'Unable to start passkey sign-in.');
    }

    const raw = optRes.data.options as RawRequestOptions;
    const publicKey: PublicKeyCredentialRequestOptions = {
        challenge: base64UrlToBuffer(raw.challenge),
        timeout: raw.timeout,
        rpId: raw.rpId,
        userVerification: raw.userVerification,
        allowCredentials: (raw.allowCredentials ?? []).map((item) => ({
            type: item.type,
            id: base64UrlToBuffer(item.id),
            transports: item.transports,
        })),
    };

    const credential = (await navigator.credentials.get({ publicKey })) as PublicKeyCredential | null;
    if (!credential) {
        throw new Error('Passkey sign-in was cancelled.');
    }

    const response = credential.response as AuthenticatorAssertionResponse;
    const payload = {
        remember,
        credential: {
            id: credential.id,
            rawId: bufferToBase64Url(credential.rawId),
            type: credential.type,
            authenticatorAttachment: credential.authenticatorAttachment ?? undefined,
            response: {
                clientDataJSON: bufferToBase64Url(response.clientDataJSON),
                authenticatorData: bufferToBase64Url(response.authenticatorData),
                signature: bufferToBase64Url(response.signature),
                userHandle: response.userHandle ? bufferToBase64Url(response.userHandle) : null,
            },
        },
    };

    const verifyRes = await fetch(route('passkey.login'), {
        method: 'POST',
        credentials: 'same-origin',
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
            'X-XSRF-TOKEN': getXsrfToken(),
        },
        body: JSON.stringify(payload),
    });

    if (!verifyRes.ok) {
        let message = 'Passkey verification failed.';
        try {
            const body = (await verifyRes.json()) as { message?: string };
            if (body.message) message = body.message;
        } catch {
            // Keep default message.
        }
        throw new Error(message);
    }

    const body = (await verifyRes.json()) as { redirect?: string };
    return body.redirect || '/control';
}
