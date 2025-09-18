import { type SharedData } from '@/types';
import { Head, Link, usePage } from '@inertiajs/react';

export default function Welcome() {
    const { auth } = usePage<SharedData>().props;

    return (
        <>
            <Head title="Student Management System">
                <link rel="preconnect" href="https://fonts.bunny.net" />
                <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
            </Head>
            <div className="flex min-h-screen flex-col items-center bg-gradient-to-br from-blue-50 to-indigo-100 p-6 text-gray-900 lg:justify-center lg:p-8 dark:from-gray-900 dark:to-gray-800 dark:text-gray-100">
                <header className="mb-8 w-full max-w-4xl">
                    <nav className="flex items-center justify-end gap-4">
                        {auth.user ? (
                            <Link
                                href={route('dashboard')}
                                className="inline-flex items-center rounded-lg border border-blue-600 bg-blue-600 px-6 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 dark:border-blue-500 dark:bg-blue-500 dark:hover:bg-blue-600"
                            >
                                Go to Dashboard
                            </Link>
                        ) : (
                            <div className="flex gap-3">
                                <Link
                                    href={route('login')}
                                    className="inline-flex items-center rounded-lg border border-gray-300 bg-white px-6 py-2 text-sm font-medium text-gray-700 transition-colors hover:bg-gray-50 dark:border-gray-600 dark:bg-gray-800 dark:text-gray-300 dark:hover:bg-gray-700"
                                >
                                    Sign In
                                </Link>
                                <Link
                                    href={route('register')}
                                    className="inline-flex items-center rounded-lg border border-blue-600 bg-blue-600 px-6 py-2 text-sm font-medium text-white transition-colors hover:bg-blue-700 dark:border-blue-500 dark:bg-blue-500 dark:hover:bg-blue-600"
                                >
                                    Get Started
                                </Link>
                            </div>
                        )}
                    </nav>
                </header>

                <main className="w-full max-w-6xl">
                    <div className="text-center mb-16">
                        <div className="mb-6">
                            <span className="text-6xl">🎓</span>
                        </div>
                        <h1 className="mb-6 text-5xl font-bold bg-gradient-to-r from-blue-600 to-indigo-600 bg-clip-text text-transparent">
                            Student Management & Invoicing System
                        </h1>
                        <p className="mb-8 text-xl text-gray-600 max-w-3xl mx-auto dark:text-gray-400">
                            Streamline your educational institution's operations with our comprehensive platform for managing students, generating invoices, processing payments, and generating insightful reports.
                        </p>
                        
                        {!auth.user && (
                            <div className="flex justify-center gap-4">
                                <Link
                                    href={route('register')}
                                    className="inline-flex items-center rounded-lg bg-blue-600 px-8 py-4 text-lg font-semibold text-white transition-colors hover:bg-blue-700 dark:bg-blue-500 dark:hover:bg-blue-600"
                                >
                                    Start Free Trial
                                </Link>
                                <Link
                                    href={route('login')}
                                    className="inline-flex items-center rounded-lg border-2 border-blue-600 px-8 py-4 text-lg font-semibold text-blue-600 transition-colors hover:bg-blue-50 dark:border-blue-400 dark:text-blue-400 dark:hover:bg-gray-800"
                                >
                                    Sign In
                                </Link>
                            </div>
                        )}
                    </div>

                    <div className="grid md:grid-cols-2 lg:grid-cols-4 gap-8 mb-16">
                        <div className="bg-white rounded-xl p-6 shadow-lg border border-gray-200 dark:bg-gray-800 dark:border-gray-700">
                            <div className="text-3xl mb-4">👥</div>
                            <h3 className="text-lg font-semibold mb-2">Student Management</h3>
                            <p className="text-gray-600 dark:text-gray-400">
                                Manage student profiles, enrollment details, and academic programs with ease.
                            </p>
                        </div>
                        
                        <div className="bg-white rounded-xl p-6 shadow-lg border border-gray-200 dark:bg-gray-800 dark:border-gray-700">
                            <div className="text-3xl mb-4">📄</div>
                            <h3 className="text-lg font-semibold mb-2">Invoice Generation</h3>
                            <p className="text-gray-600 dark:text-gray-400">
                                Create detailed invoices for tuition, hostel, transport, and other fees automatically.
                            </p>
                        </div>
                        
                        <div className="bg-white rounded-xl p-6 shadow-lg border border-gray-200 dark:bg-gray-800 dark:border-gray-700">
                            <div className="text-3xl mb-4">💳</div>
                            <h3 className="text-lg font-semibold mb-2">Payment Processing</h3>
                            <p className="text-gray-600 dark:text-gray-400">
                                Track payments from PTPTN, MARA, scholarships, and other funding sources.
                            </p>
                        </div>
                        
                        <div className="bg-white rounded-xl p-6 shadow-lg border border-gray-200 dark:bg-gray-800 dark:border-gray-700">
                            <div className="text-3xl mb-4">📊</div>
                            <h3 className="text-lg font-semibold mb-2">Analytics & Reports</h3>
                            <p className="text-gray-600 dark:text-gray-400">
                                Generate comprehensive reports on collections, outstanding fees, and trends.
                            </p>
                        </div>
                    </div>

                    <div className="bg-white rounded-2xl p-8 shadow-xl border border-gray-200 mb-16 dark:bg-gray-800 dark:border-gray-700">
                        <h2 className="text-2xl font-bold mb-6 text-center">Key Features</h2>
                        <div className="grid md:grid-cols-2 gap-6">
                            <div>
                                <h3 className="font-semibold text-lg mb-3 text-blue-600 dark:text-blue-400">For Administrators</h3>
                                <ul className="space-y-2 text-gray-600 dark:text-gray-400">
                                    <li className="flex items-center"><span className="text-green-500 mr-2">✓</span> Manage all student records</li>
                                    <li className="flex items-center"><span className="text-green-500 mr-2">✓</span> Configure fee types and amounts</li>
                                    <li className="flex items-center"><span className="text-green-500 mr-2">✓</span> Generate invoices automatically</li>
                                    <li className="flex items-center"><span className="text-green-500 mr-2">✓</span> Process payments and receipts</li>
                                    <li className="flex items-center"><span className="text-green-500 mr-2">✓</span> Access comprehensive reports</li>
                                    <li className="flex items-center"><span className="text-green-500 mr-2">✓</span> Monitor outstanding balances</li>
                                </ul>
                            </div>
                            <div>
                                <h3 className="font-semibold text-lg mb-3 text-green-600 dark:text-green-400">For Students</h3>
                                <ul className="space-y-2 text-gray-600 dark:text-gray-400">
                                    <li className="flex items-center"><span className="text-green-500 mr-2">✓</span> View personal invoices</li>
                                    <li className="flex items-center"><span className="text-green-500 mr-2">✓</span> Track payment history</li>
                                    <li className="flex items-center"><span className="text-green-500 mr-2">✓</span> Monitor outstanding balances</li>
                                    <li className="flex items-center"><span className="text-green-500 mr-2">✓</span> Access payment receipts</li>
                                    <li className="flex items-center"><span className="text-green-500 mr-2">✓</span> Update profile information</li>
                                    <li className="flex items-center"><span className="text-green-500 mr-2">✓</span> Real-time notifications</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div className="text-center bg-gradient-to-r from-blue-600 to-indigo-600 rounded-2xl p-8 text-white">
                        <h2 className="text-2xl font-bold mb-4">Ready to Get Started?</h2>
                        <p className="text-xl mb-6 opacity-90">
                            Join hundreds of educational institutions already using our platform
                        </p>
                        {!auth.user && (
                            <div className="flex justify-center gap-4">
                                <Link
                                    href={route('register')}
                                    className="inline-flex items-center rounded-lg bg-white px-6 py-3 text-lg font-semibold text-blue-600 transition-colors hover:bg-gray-100"
                                >
                                    Create Account
                                </Link>
                                <Link
                                    href={route('login')}
                                    className="inline-flex items-center rounded-lg border-2 border-white px-6 py-3 text-lg font-semibold text-white transition-colors hover:bg-white hover:text-blue-600"
                                >
                                    Sign In
                                </Link>
                            </div>
                        )}
                    </div>
                </main>

                <footer className="mt-16 text-center text-sm text-gray-600 dark:text-gray-400">
                    <p>Built with ❤️ for educational institutions worldwide</p>
                </footer>
            </div>
        </>
    );
}