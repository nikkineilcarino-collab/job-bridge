import { cn } from '@/lib/utils';
import { ImgHTMLAttributes } from 'react';

export default function AppLogoIcon(props: ImgHTMLAttributes<HTMLImageElement>) {
    const { className, alt = 'JobBridge logo', ...rest } = props;

    return (
        <img
            src="/images/jobbridge-logo.png"
            alt={alt}
            className={cn('h-9 w-auto object-contain', className)}
            {...rest}
        />
    );
}
