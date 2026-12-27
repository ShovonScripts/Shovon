<script setup lang="ts">
import NavFooter from '@/components/NavFooter.vue';
import NavUser from '@/components/NavUser.vue';
import {
    Sidebar,
    SidebarContent,
    SidebarFooter,
    SidebarGroup,
    SidebarGroupLabel,
    SidebarHeader,
    SidebarMenu,
    SidebarMenuButton,
    SidebarMenuItem,
} from '@/components/ui/sidebar';
import { type NavItem, type SharedData } from '@/types';
import { Link, usePage } from '@inertiajs/vue3';
import {
    Activity,
    Award,
    Briefcase,
    ExternalLink,
    FileText,
    FolderKanban,
    Globe,
    GraduationCap,
    History,
    Image,
    Inbox,
    Layers,
    LayoutGrid,
    Link2,
    Mail,
    Search,
    Settings,
    ShieldCheck,
    Sparkles,
    Tag,
    User,
    Wrench,
} from 'lucide-vue-next';
import { computed, type Component } from 'vue';
import AppLogo from './AppLogo.vue';

interface ControlNavEntry {
    title: string;
    href?: string;
    icon: Component;
    ownerOnly?: boolean;
}

interface ControlNavGroup {
    label: string;
    ownerOnly?: boolean;
    items: ControlNavEntry[];
}

const page = usePage<SharedData>();
const roles = computed(() => page.props.auth.user?.roles ?? []);
const isOwner = computed(() => roles.value.includes('owner'));

const navGroups: ControlNavGroup[] = [
    {
        label: 'Overview',
        items: [{ title: 'Dashboard', href: '/control', icon: LayoutGrid }],
    },
    {
        label: 'Identity',
        items: [
            { title: 'Profile', href: '/control/identity/profile', icon: User },
            { title: 'Social links', href: '/control/identity/social-links', icon: Link2 },
        ],
    },
    {
        label: 'Career',
        items: [
            { title: 'Experience', href: '/control/career/experience', icon: Briefcase },
            { title: 'Education', href: '/control/career/education', icon: GraduationCap },
            { title: 'Certifications', href: '/control/career/certifications', icon: Award },
            { title: 'Achievements', href: '/control/career/achievements', icon: Sparkles },
        ],
    },
    {
        label: 'Capabilities',
        items: [
            { title: 'Categories', href: '/control/capabilities/categories', icon: Layers },
            { title: 'Skills', href: '/control/capabilities/skills', icon: ShieldCheck },
            { title: 'Tools', href: '/control/capabilities/tools', icon: Wrench },
        ],
    },
    {
        label: 'Work',
        items: [
            { title: 'Projects', href: '/control/work/projects', icon: FolderKanban },
            { title: 'Project categories', href: '/control/work/project-categories', icon: Tag },
        ],
    },
    {
        label: 'Resume',
        items: [
            { title: 'Variants', href: '/control/resume/variants', icon: FileText },
            { title: 'Versions', href: '/control/resume/versions', icon: History, ownerOnly: true },
        ],
    },
    {
        label: 'Content',
        items: [
            { title: 'Creative', href: '/control/content/creative', icon: Image },
            { title: 'Articles', href: '/control/content/articles', icon: FileText },
            { title: 'Now page', href: '/control/content/now', icon: Sparkles },
            { title: 'Navigation', href: '/control/content/navigation', icon: Link2 },
            { title: 'Documents', href: '/control/content/documents', icon: Award },
        ],
    },
    {
        label: 'Site',
        items: [
            { title: 'Homepage sections', href: '/control/site/homepage-sections', icon: Layers },
            { title: 'Media', href: '/control/site/media', icon: Image },
            { title: 'SEO', href: '/control/site/seo', icon: Search },
            { title: 'Inbox', href: '/control/site/inbox', icon: Inbox, ownerOnly: true },
        ],
    },
    {
        label: 'Insights',
        ownerOnly: true,
        items: [{ title: 'Analytics', href: '/control/insights/analytics', icon: Activity, ownerOnly: true }],
    },
    {
        label: 'System',
        ownerOnly: true,
        items: [
            { title: 'Activity', href: '/control/system/activity', icon: Activity, ownerOnly: true },
            { title: 'Revisions', href: '/control/system/revisions', icon: History, ownerOnly: true },
            { title: 'Data export', href: '/control/system/export', icon: FileText, ownerOnly: true },
            { title: 'Login history', href: '/control/system/login-history', icon: Mail, ownerOnly: true },
            { title: 'Settings', href: '/control/system/settings', icon: Settings, ownerOnly: true },
        ],
    },
];

const visibleGroups = computed(() =>
    navGroups
        .filter((group) => !group.ownerOnly || isOwner.value)
        .map((group) => ({
            ...group,
            items: group.items.filter((item) => !item.ownerOnly || isOwner.value),
        }))
        .filter((group) => group.items.length > 0),
);

const footerNavItems: NavItem[] = [
    {
        title: 'View public site',
        href: '/',
        icon: Globe,
    },
    {
        title: 'Security settings',
        href: '/settings/security',
        icon: ExternalLink,
    },
];
</script>

<template>
    <Sidebar collapsible="icon" variant="inset">
        <SidebarHeader>
            <SidebarMenu>
                <SidebarMenuItem>
                    <SidebarMenuButton size="lg" as-child>
                        <Link :href="route('control.dashboard')">
                            <AppLogo />
                        </Link>
                    </SidebarMenuButton>
                </SidebarMenuItem>
            </SidebarMenu>
        </SidebarHeader>

        <SidebarContent>
            <SidebarGroup v-for="group in visibleGroups" :key="group.label" class="px-2.5 py-1">
                <SidebarGroupLabel class="text-[11px] font-semibold tracking-wider text-ink-muted uppercase">{{ group.label }}</SidebarGroupLabel>
                <SidebarMenu>
                    <SidebarMenuItem v-for="item in group.items" :key="item.title">
                        <SidebarMenuButton
                            v-if="item.href"
                            as-child
                            :is-active="item.href === '/control' ? page.url === '/control' : page.url.startsWith(item.href)"
                        >
                            <Link :href="item.href">
                                <component :is="item.icon" />
                                <span>{{ item.title }}</span>
                            </Link>
                        </SidebarMenuButton>
                        <SidebarMenuButton v-else disabled class="cursor-not-allowed opacity-55">
                            <component :is="item.icon" />
                            <span>{{ item.title }}</span>
                        </SidebarMenuButton>
                    </SidebarMenuItem>
                </SidebarMenu>
            </SidebarGroup>
        </SidebarContent>

        <SidebarFooter>
            <NavFooter :items="footerNavItems" />
            <NavUser />
        </SidebarFooter>
    </Sidebar>
    <slot />
</template>
