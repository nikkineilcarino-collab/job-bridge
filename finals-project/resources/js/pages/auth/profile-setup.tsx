import { Head, Form } from '@inertiajs/react';
import { useMemo } from 'react';

import InputError from '@/components/input-error';
import TextLink from '@/components/text-link';
import { Button } from '@/components/ui/button';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Spinner } from '@/components/ui/spinner';
import AuthLayout from '@/layouts/auth-layout';
import { dashboard, logout } from '@/routes';

type ProfileSetupProps = {
    availableSkills: string[];
    selectedSkills: string[];
    profile: {
        bio?: string | null;
        headline?: string | null;
        location?: string | null;
        education?: string | null;
        experience_years?: number | null;
        contact_info?: string | null;
        availability?: string | null;
    };
    media: {
        avatar_url?: string | null;
        resume_url?: string | null;
    };
};

export default function ProfileSetup({
    availableSkills,
    selectedSkills,
    profile,
    media,
}: ProfileSetupProps) {
    const sortedSkills = useMemo(
        () =>
            [...availableSkills].sort((a, b) =>
                a.localeCompare(b, undefined, { sensitivity: 'base' }),
            ),
        [availableSkills],
    );

    return (
        <AuthLayout
            title="Complete your JobBridge profile"
            description="Upload your resume, share a short bio, and tag the skills you want us to use for proactive matching."
        >
            <Head title="Profile setup" />

            <div className="flex items-center justify-end">
                <Form method="post" action={logout().url()}>
                    <Button variant="ghost" type="submit" className="text-sm text-muted-foreground hover:text-foreground">
                        Sign out
                    </Button>
                </Form>
            </div>

            <Form
                method="post"
                action="/profile/setup"
                encType="multipart/form-data"
                className="space-y-8"
            >
                {({ processing, errors }) => (
                    <>
                        <section className="grid gap-6 rounded-2xl border border-border/60 p-6 shadow-sm">
                            <div>
                                <h2 className="text-lg font-semibold">
                                    Step 1 · Brand yourself
                                </h2>
                                <p className="text-sm text-muted-foreground">
                                    Choose a friendly photo, give us your quick
                                    pitch, and tell us where you are.
                                </p>
                            </div>

                            <div className="grid gap-6 md:grid-cols-2">
                                <div className="grid gap-2">
                                    <Label htmlFor="avatar">
                                        Profile picture
                                    </Label>
                                    <Input
                                        id="avatar"
                                        name="avatar"
                                        type="file"
                                        accept="image/*"
                                    />
                                    {media.avatar_url && (
                                        <p className="text-sm text-muted-foreground">
                                            Current photo:{' '}
                                            <TextLink
                                                href={media.avatar_url}
                                                target="_blank"
                                                rel="noopener noreferrer"
                                            >
                                                preview
                                            </TextLink>
                                        </p>
                                    )}
                                    <InputError message={errors.avatar} />
                                </div>

                                <div className="grid gap-2">
                                    <Label htmlFor="headline">
                                        Professional headline
                                    </Label>
                                    <Input
                                        id="headline"
                                        name="headline"
                                        required
                                        maxLength={120}
                                        defaultValue={profile.headline ?? ''}
                                        placeholder="e.g., Laravel Full-Stack Developer"
                                    />
                                    <InputError message={errors.headline} />
                                </div>
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="bio">
                                    Short bio / elevator pitch
                                </Label>
                                <textarea
                                    id="bio"
                                    name="bio"
                                    required
                                    minLength={40}
                                    className="min-h-[120px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-1 focus:ring-foreground"
                                    defaultValue={profile.bio ?? ''}
                                    placeholder="Tell employers about your superpowers, what you are learning next, and what type of role excites you."
                                />
                                <InputError message={errors.bio} />
                            </div>
                        </section>

                        <section className="grid gap-6 rounded-2xl border border-border/60 p-6 shadow-sm">
                            <div>
                                <h2 className="text-lg font-semibold">
                                    Step 2 · Experience snapshot
                                </h2>
                                <p className="text-sm text-muted-foreground">
                                    Let us know how many years you have, your
                                    current location, and how to reach you.
                                </p>
                            </div>

                            <div className="grid gap-6 md:grid-cols-2">
                                <div className="grid gap-2">
                                    <Label htmlFor="location">Location</Label>
                                    <Input
                                        id="location"
                                        name="location"
                                        required
                                        defaultValue={profile.location ?? ''}
                                        placeholder="Metro Manila, PH"
                                    />
                                    <InputError message={errors.location} />
                                </div>

                                <div className="grid gap-2">
                                    <Label htmlFor="experience_years">
                                        Years of experience
                                    </Label>
                                    <Input
                                        id="experience_years"
                                        name="experience_years"
                                        type="number"
                                        min={0}
                                        max={50}
                                        defaultValue={
                                            profile.experience_years ?? ''
                                        }
                                    />
                                    <InputError
                                        message={errors.experience_years}
                                    />
                                </div>
                            </div>

                            <div className="grid gap-6 md:grid-cols-2">
                                <div className="grid gap-2">
                                    <Label htmlFor="education">Education</Label>
                                    <Input
                                        id="education"
                                        name="education"
                                        defaultValue={profile.education ?? ''}
                                        placeholder="BS Information Technology, FEU"
                                    />
                                    <InputError message={errors.education} />
                                </div>

                                <div className="grid gap-2">
                                    <Label htmlFor="contact_info">
                                        Best contact details
                                    </Label>
                                    <Input
                                        id="contact_info"
                                        name="contact_info"
                                        defaultValue={profile.contact_info ?? ''}
                                        placeholder="+63 917 555 1234 · nikki@example.com"
                                    />
                                    <InputError message={errors.contact_info} />
                                </div>
                            </div>

                            <div className="grid gap-2">
                                <Label htmlFor="availability">
                                    Availability
                                </Label>
                                <Input
                                    id="availability"
                                    name="availability"
                                    defaultValue={profile.availability ?? ''}
                                    placeholder="Available for remote roles · Can start in 30 days"
                                />
                                <InputError message={errors.availability} />
                            </div>
                        </section>

                        <section className="grid gap-6 rounded-2xl border border-border/60 p-6 shadow-sm">
                            <div>
                                <h2 className="text-lg font-semibold">
                                    Step 3 · Resume & skills
                                </h2>
                                <p className="text-sm text-muted-foreground">
                                    Upload your latest resume and pick at least
                                    one skill so our matching engine can work
                                    its magic.
                                </p>
                            </div>

                            <div className="grid gap-6 md:grid-cols-2">
                                <div className="grid gap-2">
                                    <Label htmlFor="resume">Resume</Label>
                                    <Input
                                        id="resume"
                                        name="resume"
                                        type="file"
                                        accept=".pdf,.doc,.docx"
                                    />
                                    {media.resume_url && (
                                        <p className="text-sm text-muted-foreground">
                                            Current resume:{' '}
                                            <TextLink
                                                href={media.resume_url}
                                                target="_blank"
                                                rel="noopener noreferrer"
                                            >
                                                download
                                            </TextLink>
                                        </p>
                                    )}
                                    <InputError message={errors.resume} />
                                </div>

                                <div className="grid gap-2">
                                    <Label htmlFor="additional_skills">
                                        Add custom skills
                                    </Label>
                                    <textarea
                                        id="additional_skills"
                                        name="additional_skills"
                                        className="min-h-[90px] w-full rounded-md border border-input bg-background px-3 py-2 text-sm shadow-sm focus:outline-none focus:ring-1 focus:ring-foreground"
                                        placeholder="Separate skills with commas (e.g. Data Analysis, Tagalog Copywriting)."
                                    />
                                    <InputError
                                        message={errors.additional_skills}
                                    />
                                </div>
                            </div>

                            <div className="grid gap-4">
                                <Label>
                                    Pick your skills{' '}
                                    <span className="text-xs uppercase text-muted-foreground">
                                        (check everything that applies)
                                    </span>
                                </Label>
                                <div className="grid gap-3 md:grid-cols-2">
                                    {sortedSkills.map((skill) => (
                                        <label
                                            className="flex items-center gap-2 text-sm text-muted-foreground"
                                            key={skill}
                                        >
                                            <input
                                                type="checkbox"
                                                name="skills[]"
                                                value={skill}
                                                defaultChecked={selectedSkills.includes(
                                                    skill,
                                                )}
                                                className="h-4 w-4 rounded border-border text-foreground focus:ring-foreground"
                                            />
                                            {skill}
                                        </label>
                                    ))}
                                </div>
                                <InputError message={errors.skills} />
                            </div>
                        </section>

                        <div className="flex flex-wrap items-center justify-between gap-3">
                            <div className="text-sm text-muted-foreground">
                                Need to skip for now?{' '}
                                <TextLink href={dashboard()}>
                                    Go to dashboard
                                </TextLink>
                            </div>
                            <Button
                                type="submit"
                                className="min-w-[180px]"
                                disabled={processing}
                            >
                                {processing && <Spinner />}
                                Save profile
                            </Button>
                        </div>
                    </>
                )}
            </Form>
        </AuthLayout>
    );
}
