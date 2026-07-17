import InputError from '@/Components/InputError';
import InputLabel from '@/Components/InputLabel';
import TextInput from '@/Components/TextInput';
import CrmLayout from '@/Layouts/CrmLayout';
import { Head, Link, useForm, usePage } from '@inertiajs/react';
import { FormEventHandler, useState } from 'react';

type ContactRow = {
    id: number;
    name: string;
    email: string | null;
    phone: string | null;
    job_title: string | null;
    is_primary: boolean;
    status: string;
    account: { id: number; name: string } | null;
    assignee: string | null;
};

type Option = { id: number; name: string };

const fieldClass =
    'mt-1 block w-full rounded-xl border-slate-200 bg-slate-50 px-3 py-2 text-sm focus:border-emerald-500 focus:ring-emerald-500 dark:border-slate-700 dark:bg-slate-800';

export default function ContactsIndex({
    contacts,
    accounts,
    stats,
}: {
    contacts: { data: ContactRow[] };
    accounts: Option[];
    team: Option[];
    stats: { total: number; primary: number };
}) {
    const flash = (usePage().props as { flash?: { success?: string } }).flash;
    const [showForm, setShowForm] = useState(false);

    const { data, setData, post, processing, errors, reset } = useForm({
        first_name: '',
        last_name: '',
        email: '',
        phone: '',
        job_title: '',
        account_id: '' as string | number,
        is_primary: false,
    });

    const submit: FormEventHandler = (e) => {
        e.preventDefault();
        post(route('contacts.store'), {
            onSuccess: () => {
                reset();
                setShowForm(false);
            },
        });
    };

    return (
        <CrmLayout title="Contacts">
            <Head title="Contacts" />

            {flash?.success && (
                <div className="mb-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 dark:border-emerald-900 dark:bg-emerald-950/40 dark:text-emerald-200">
                    {flash.success}
                </div>
            )}

            <div className="mb-6 flex flex-wrap items-center justify-between gap-3">
                <div>
                    <h2 className="text-xl font-bold">Contacts</h2>
                    <p className="text-sm text-slate-500">
                        People linked to company accounts
                    </p>
                </div>
                <button
                    type="button"
                    onClick={() => setShowForm(!showForm)}
                    className="rounded-xl bg-emerald-600 px-4 py-2 text-sm font-semibold text-white"
                >
                    {showForm ? 'Close' : '+ Add contact'}
                </button>
            </div>

            <div className="mb-6 grid gap-3 sm:grid-cols-2">
                <StatCard label="Total contacts" value={stats.total} />
                <StatCard label="Primary contacts" value={stats.primary} />
            </div>

            {showForm && (
                <form
                    onSubmit={submit}
                    className="mb-6 rounded-2xl border border-slate-200 bg-white p-5 dark:border-slate-800 dark:bg-slate-900"
                >
                    <h3 className="font-semibold">New contact</h3>
                    <div className="mt-4 grid gap-4 sm:grid-cols-2">
                        <div>
                            <InputLabel htmlFor="first_name" value="First name *" />
                            <TextInput
                                id="first_name"
                                value={data.first_name}
                                className={fieldClass}
                                onChange={(e) => setData('first_name', e.target.value)}
                                required
                            />
                            <InputError message={errors.first_name} />
                        </div>
                        <div>
                            <InputLabel htmlFor="last_name" value="Last name" />
                            <TextInput
                                id="last_name"
                                value={data.last_name}
                                className={fieldClass}
                                onChange={(e) => setData('last_name', e.target.value)}
                            />
                        </div>
                        <div>
                            <InputLabel htmlFor="email" value="Email" />
                            <TextInput
                                id="email"
                                type="email"
                                value={data.email}
                                className={fieldClass}
                                onChange={(e) => setData('email', e.target.value)}
                            />
                        </div>
                        <div>
                            <InputLabel htmlFor="phone" value="Phone" />
                            <TextInput
                                id="phone"
                                value={data.phone}
                                className={fieldClass}
                                onChange={(e) => setData('phone', e.target.value)}
                            />
                        </div>
                        <div>
                            <InputLabel htmlFor="job_title" value="Job title" />
                            <TextInput
                                id="job_title"
                                value={data.job_title}
                                className={fieldClass}
                                onChange={(e) => setData('job_title', e.target.value)}
                            />
                        </div>
                        <div>
                            <InputLabel htmlFor="account_id" value="Company" />
                            <select
                                id="account_id"
                                className={fieldClass}
                                value={data.account_id}
                                onChange={(e) => setData('account_id', e.target.value)}
                            >
                                <option value="">None</option>
                                {accounts.map((a) => (
                                    <option key={a.id} value={a.id}>
                                        {a.name}
                                    </option>
                                ))}
                            </select>
                        </div>
                        <div className="flex items-center gap-2 sm:col-span-2">
                            <input
                                id="is_primary"
                                type="checkbox"
                                checked={data.is_primary}
                                onChange={(e) => setData('is_primary', e.target.checked)}
                            />
                            <label htmlFor="is_primary" className="text-sm">
                                Primary contact for this company
                            </label>
                        </div>
                    </div>
                    <button
                        type="submit"
                        disabled={processing}
                        className="mt-4 rounded-xl bg-emerald-600 px-5 py-2.5 text-sm font-semibold text-white"
                    >
                        Save contact
                    </button>
                </form>
            )}

            <div className="overflow-hidden rounded-2xl border border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-900">
                <table className="min-w-full text-sm">
                    <thead className="bg-slate-50 text-left text-xs uppercase text-slate-500 dark:bg-slate-800/50">
                        <tr>
                            <th className="px-4 py-3">Contact</th>
                            <th className="px-4 py-3">Company</th>
                            <th className="px-4 py-3">Title</th>
                            <th className="px-4 py-3">Phone</th>
                            <th className="px-4 py-3">Primary</th>
                        </tr>
                    </thead>
                    <tbody className="divide-y divide-slate-100 dark:divide-slate-800">
                        {contacts.data.length === 0 ? (
                            <tr>
                                <td colSpan={5} className="px-4 py-10 text-center text-slate-500">
                                    No contacts yet.
                                </td>
                            </tr>
                        ) : (
                            contacts.data.map((c) => (
                                <tr key={c.id}>
                                    <td className="px-4 py-3">
                                        <div className="font-medium">{c.name}</div>
                                        <div className="text-xs text-slate-500">
                                            {c.email || '—'}
                                        </div>
                                    </td>
                                    <td className="px-4 py-3">
                                        {c.account ? (
                                            <Link
                                                href={route('companies.show', c.account.id)}
                                                className="text-emerald-600 hover:underline"
                                            >
                                                {c.account.name}
                                            </Link>
                                        ) : (
                                            '—'
                                        )}
                                    </td>
                                    <td className="px-4 py-3">{c.job_title || '—'}</td>
                                    <td className="px-4 py-3">{c.phone || '—'}</td>
                                    <td className="px-4 py-3">{c.is_primary ? 'Yes' : '—'}</td>
                                </tr>
                            ))
                        )}
                    </tbody>
                </table>
            </div>
        </CrmLayout>
    );
}

function StatCard({ label, value }: { label: string; value: number }) {
    return (
        <div className="rounded-xl border border-slate-200 bg-white px-4 py-3 dark:border-slate-800 dark:bg-slate-900">
            <div className="text-xs text-slate-500">{label}</div>
            <div className="text-2xl font-bold">{value}</div>
        </div>
    );
}
