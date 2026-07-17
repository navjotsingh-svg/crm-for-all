import { Link } from '@inertiajs/react';
import { PropsWithChildren } from 'react';

type AuthSplitLayoutProps = PropsWithChildren<{
    title: string;
    subtitle: string;
    step?: { current: number; total: number; label: string };
    trialDays?: number;
}>;

export default function AuthSplitLayout({
    children,
    title,
    subtitle,
    step,
    trialDays = 14,
}: AuthSplitLayoutProps) {
    return (
        <div className="min-h-screen bg-slate-950 lg:grid lg:grid-cols-2">
            <div className="relative hidden overflow-hidden bg-slate-950 px-10 py-12 lg:flex lg:flex-col lg:justify-between">
                <div className="absolute inset-0 overflow-hidden">
                    <div className="absolute -left-24 top-0 h-80 w-80 rounded-full bg-emerald-500/15 blur-3xl" />
                    <div className="absolute bottom-0 right-0 h-96 w-96 rounded-full bg-teal-500/10 blur-3xl" />
                </div>

                <div className="relative">
                    <Link href="/" className="inline-block">
                        <p className="text-xs font-semibold uppercase tracking-[0.22em] text-emerald-400">
                            Girafe IQ
                        </p>
                        <p className="mt-1 text-sm text-slate-400">
                            CRM for every industry
                        </p>
                    </Link>
                </div>

                <div className="relative">
                    {step && (
                        <p className="text-xs font-semibold uppercase tracking-wider text-emerald-400">
                            Step {step.current} of {step.total} · {step.label}
                        </p>
                    )}
                    <h1 className="mt-3 text-3xl font-bold leading-tight text-white">
                        {title}
                    </h1>
                    <p className="mt-3 max-w-md text-slate-400">{subtitle}</p>

                    <div className="mt-8 inline-flex items-center gap-2 rounded-full border border-emerald-800/60 bg-emerald-950/50 px-4 py-2 text-sm text-emerald-200">
                        <span className="h-2 w-2 rounded-full bg-emerald-400" />
                        {trialDays}-day free trial · No credit card
                    </div>

                    <ul className="mt-10 space-y-3 text-sm text-slate-400">
                        <li className="flex items-center gap-2">
                            <span className="text-emerald-400">✓</span>
                            Industry-tailored pipeline & fields
                        </li>
                        <li className="flex items-center gap-2">
                            <span className="text-emerald-400">✓</span>
                            Lead sources & team roles auto-configured
                        </li>
                        <li className="flex items-center gap-2">
                            <span className="text-emerald-400">✓</span>
                            Dashboard ready in under 2 minutes
                        </li>
                    </ul>
                </div>

                <p className="relative text-xs text-slate-600">
                    Every enquiry captured. Every follow-up tracked. Every sale
                    measured.
                </p>
            </div>

            <div className="flex min-h-screen flex-col justify-center bg-slate-50 px-4 py-10 sm:px-8 lg:px-12">
                <div className="mx-auto w-full max-w-md">
                    <div className="mb-8 lg:hidden">
                        <Link href="/">
                            <p className="text-xs font-semibold uppercase tracking-[0.18em] text-emerald-700">
                                Girafe IQ
                            </p>
                        </Link>
                        <h2 className="mt-2 text-2xl font-bold text-slate-900">
                            {title}
                        </h2>
                        <p className="mt-1 text-sm text-slate-500">{subtitle}</p>
                    </div>

                    <div className="rounded-2xl border border-slate-200 bg-white p-6 shadow-xl shadow-slate-200/60 sm:p-8">
                        {children}
                    </div>
                </div>
            </div>
        </div>
    );
}
