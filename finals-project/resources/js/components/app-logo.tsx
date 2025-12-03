import AppLogoIcon from './app-logo-icon';

export default function AppLogo() {
    return (
        <div className="flex items-center gap-3">
            <div className="flex h-10 w-10 items-center justify-center rounded-lg bg-sidebar-primary/90 shadow-sm">
                <AppLogoIcon className="h-9 w-auto" />
            </div>
            <div className="grid text-left leading-tight">
                <span className="text-sm font-semibold text-sidebar-foreground">
                    JobBridge
                </span>
                <span className="text-xs text-sidebar-foreground/70">
                    Hiring platform
                </span>
            </div>
        </div>
    );
}
