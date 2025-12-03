import { home } from '@/routes';
import { Link } from '@inertiajs/react';
import { type PropsWithChildren } from 'react';

interface AuthLayoutProps {
    name?: string;
    title?: string;
    description?: string;
}

export default function AuthSimpleLayout({
    children,
    title,
    description,
}: PropsWithChildren<AuthLayoutProps>) {
    const heading = title || 'JobBridge';
    const subtitle =
        description ||
        'Enter your credentials to continue using the JobBridge platform.';

    return (
        <div className="auth-shell">
            <div className="auth-card">
                <header className="auth-topbar">
                    <Link href={home()} className="auth-brand">
                        <img
                            src="/images/jobbridge-logo.png"
                            alt="JobBridge logo"
                            className="auth-logo"
                        />
                        <div>
                            <div className="auth-brand-title">JobBridge</div>
                            <div className="auth-brand-sub">
                                Philippine intuitive hiring platform
                            </div>
                        </div>
                    </Link>
                    <nav className="auth-nav" aria-label="Primary">
                        <Link href="/features">Features</Link>
                        <Link href="/live-jobs">Live Jobs</Link>
                        <Link href="/skill-graph">Skill Graph</Link>
                        <Link href="/talents">Talent Directory</Link>
                    </nav>
                </header>
                <div className="auth-grid">
                    <div className="auth-aside">
                        <p className="auth-headline">
                            Match Filipino talent to dignified work - faster,
                            fairer, smarter.
                        </p>

                        <div className="auth-chip-row">
                            <span className="auth-chip">Proactive matching</span>
                            <span className="auth-chip">Workflow visibility</span>
                            <span className="auth-chip">Governance & insights</span>
                        </div>

                        <p className="auth-muted">
                            The same gradients and glassmorphism as the landing
                            page now frame every sign-in and sign-up screen, so
                            the experience stays on brand.
                        </p>
                    </div>

                    <div className="auth-form-card">
                        <div className="auth-form-header">
                            <span className="auth-chip subtle">Secure portal</span>
                            <h1 className="auth-form-title">{heading}</h1>
                            <p className="auth-muted">{subtitle}</p>
                        </div>

                        <div className="auth-form-body">{children}</div>
                    </div>
                </div>
            </div>
        </div>
    );
}
