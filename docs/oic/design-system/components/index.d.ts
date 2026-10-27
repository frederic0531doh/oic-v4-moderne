// OIC — types des composants (documentation). Global : window.OIC
import type { ReactNode } from 'react';

export type IconName = 'arrow-right' | 'external-link' | 'chevron-down' | 'alert' | 'info' | 'check' | 'x' | 'clock' | 'phone' | 'mail' | 'map-pin' | 'calendar' | 'trending-up' | 'globe' | 'search' | 'menu' | 'download';

export interface ButtonProps { variant?: 'primary' | 'accent' | 'secondary' | 'ghost' | 'inverse'; size?: 'sm' | 'md' | 'lg'; icon?: IconName; iconRight?: IconName; href?: string; external?: boolean; type?: 'button' | 'submit'; disabled?: boolean; onClick?: () => void; children: ReactNode; }
export interface BadgeProps { tone?: 'info' | 'succes' | 'attente' | 'danger' | 'neutre'; icon?: IconName | false; children: ReactNode; }
export interface IconProps { name: IconName; size?: number; strokeWidth?: number; label?: string; }
export interface SectionTitleProps { strong: string; light?: string; number?: string | number; eyebrow?: string; as?: 'h1' | 'h2' | 'h3'; align?: 'left' | 'center'; inverse?: boolean; children?: ReactNode; }
export interface FlagLineProps { width?: number | string; align?: 'left' | 'center'; }
export interface NavItem { label: string; href?: string; active?: boolean; external?: boolean; children?: NavItem[]; }
export interface NavBarProps { logoSrc: string; items: NavItem[]; lang?: 'FR' | 'EN'; homeHref?: string; defaultOpen?: number; }
export interface HeroProps { title: string; subtitle?: string; eyebrow?: string; image?: string; patternSrc?: string; actions?: ReactNode; slides?: number; current?: number; }
export interface ServiceCardProps { sigle: string; title: string; description?: string; href?: string; linkLabel?: string; external?: boolean; }
export interface NewsCardProps { title: string; href?: string; date?: string; category?: string; excerpt?: string; image?: string; imageAlt?: string; placeholderSrc?: string; layout?: 'column' | 'row'; }
export interface StatTileProps { value: string; unit?: string; label: string; trend?: string; trendTone?: 'up' | 'down'; inverse?: boolean; }
export interface TimelineProps { items: { year: string; title: string; text?: string; highlight?: boolean }[]; }
export interface CircleFrameProps { src?: string; alt?: string; size?: number; }
export interface QuoteProps { author: string; role?: string; children: string; }
export interface NoticeProps { tone?: 'info' | 'attente' | 'succes' | 'danger'; title?: string; children?: ReactNode; }
export interface FormFieldProps { label: string; as?: 'input' | 'select' | 'textarea'; options?: string[]; hint?: string; error?: string; required?: boolean; id?: string; [nativeAttr: string]: unknown; }
export interface FooterProps { logoSrc: string; contact?: { address?: string; phone?: string; email?: string }; columns: { title: string; links: string[] }[]; legal?: string; }
