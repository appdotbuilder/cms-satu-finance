import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem, type SharedData } from '@/types';
import { Head, usePage } from '@inertiajs/react';

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/dashboard',
    },
];

interface DashboardProps {
    stats?: {
        totalStudents: number;
        activeStudents: number;
        totalOutstanding: number;
        thisMonthPayments: number;
    };
    recentPayments?: Array<{
        id: number;
        payment_date: string;
        total_amount: number;
        student: {
            name: string;
            identity_number: string;
        };
        payment_fund: {
            name: string;
        };
    }>;
    overdueInvoices?: Array<{
        id: number;
        invoice_date: string;
        due_date: string;
        total_amount: number;
        student: {
            name: string;
            identity_number: string;
        };
    }>;
    monthlyCollections?: Array<{
        month: string;
        total: number;
    }>;
    student?: {
        id: number;
        name: string;
        identity_number: string;
        email: string;
        balance: number;
    };
    pendingInvoices?: Array<{
        id: number;
        invoice_date: string;
        due_date: string;
        total_amount: number;
        paid_amount: number;
        status: string;
        items: Array<{
            description: string;
            amount: number;
            quantity: number;
            total: number;
        }>;
    }>;
    balance?: number;
    [key: string]: unknown;
}

export default function Dashboard(props: DashboardProps) {
    const { auth } = usePage<SharedData>().props;
    const { stats, recentPayments, overdueInvoices, monthlyCollections, student, pendingInvoices, balance } = props;

    const formatCurrency = (amount: number) => {
        return new Intl.NumberFormat('en-MY', {
            style: 'currency',
            currency: 'MYR',
        }).format(amount);
    };

    const formatDate = (dateString: string) => {
        return new Date(dateString).toLocaleDateString('en-MY');
    };

    if (auth.user?.role === 'student' && student) {
        return (
            <AppLayout breadcrumbs={breadcrumbs}>
                <Head title="Student Dashboard" />
                <div className="space-y-6">
                    {/* Student Welcome */}
                    <div className="bg-gradient-to-r from-blue-600 to-indigo-600 rounded-lg p-6 text-white">
                        <h1 className="text-2xl font-bold">Welcome back, {student.name}! 👋</h1>
                        <p className="text-blue-100 mt-1">ID: {student.identity_number}</p>
                    </div>

                    {/* Balance Overview */}
                    <div className="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <Card className={`${balance && balance > 0 ? 'border-red-200 bg-red-50 dark:border-red-800 dark:bg-red-950' : 'border-green-200 bg-green-50 dark:border-green-800 dark:bg-green-950'}`}>
                            <CardHeader>
                                <CardTitle className="text-sm font-medium">Outstanding Balance</CardTitle>
                            </CardHeader>
                            <CardContent>
                                <div className={`text-2xl font-bold ${balance && balance > 0 ? 'text-red-600 dark:text-red-400' : 'text-green-600 dark:text-green-400'}`}>
                                    {formatCurrency(balance || 0)}
                                </div>
                            </CardContent>
                        </Card>

                        <Card>
                            <CardHeader>
                                <CardTitle className="text-sm font-medium">Pending Invoices</CardTitle>
                            </CardHeader>
                            <CardContent>
                                <div className="text-2xl font-bold text-orange-600 dark:text-orange-400">
                                    {pendingInvoices?.length || 0}
                                </div>
                            </CardContent>
                        </Card>

                        <Card>
                            <CardHeader>
                                <CardTitle className="text-sm font-medium">Recent Payments</CardTitle>
                            </CardHeader>
                            <CardContent>
                                <div className="text-2xl font-bold text-blue-600 dark:text-blue-400">
                                    {recentPayments?.length || 0}
                                </div>
                            </CardContent>
                        </Card>
                    </div>

                    {/* Pending Invoices */}
                    {pendingInvoices && pendingInvoices.length > 0 && (
                        <Card>
                            <CardHeader>
                                <CardTitle>Pending Invoices</CardTitle>
                                <CardDescription>Invoices requiring your attention</CardDescription>
                            </CardHeader>
                            <CardContent>
                                <div className="space-y-4">
                                    {pendingInvoices.map((invoice) => (
                                        <div key={invoice.id} className="flex items-center justify-between p-4 border rounded-lg">
                                            <div>
                                                <p className="font-medium">Invoice #{invoice.id}</p>
                                                <p className="text-sm text-muted-foreground">
                                                    Due: {formatDate(invoice.due_date)}
                                                </p>
                                                <div className="text-xs text-muted-foreground mt-1">
                                                    {invoice.items.map((item, index) => (
                                                        <span key={index}>
                                                            {item.description}
                                                            {index < invoice.items.length - 1 ? ', ' : ''}
                                                        </span>
                                                    ))}
                                                </div>
                                            </div>
                                            <div className="text-right">
                                                <p className="font-bold">{formatCurrency(invoice.total_amount)}</p>
                                                {invoice.paid_amount > 0 && (
                                                    <p className="text-sm text-green-600">
                                                        Paid: {formatCurrency(invoice.paid_amount)}
                                                    </p>
                                                )}
                                                <span className={`inline-block px-2 py-1 text-xs rounded-full ${
                                                    invoice.status === 'overdue' 
                                                        ? 'bg-red-100 text-red-800 dark:bg-red-900 dark:text-red-200'
                                                        : invoice.status === 'partial'
                                                        ? 'bg-yellow-100 text-yellow-800 dark:bg-yellow-900 dark:text-yellow-200'
                                                        : 'bg-orange-100 text-orange-800 dark:bg-orange-900 dark:text-orange-200'
                                                }`}>
                                                    {invoice.status}
                                                </span>
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </CardContent>
                        </Card>
                    )}

                    {/* Recent Payments */}
                    {recentPayments && recentPayments.length > 0 && (
                        <Card>
                            <CardHeader>
                                <CardTitle>Recent Payments</CardTitle>
                                <CardDescription>Your payment history</CardDescription>
                            </CardHeader>
                            <CardContent>
                                <div className="space-y-4">
                                    {recentPayments.map((payment) => (
                                        <div key={payment.id} className="flex items-center justify-between p-4 border rounded-lg">
                                            <div>
                                                <p className="font-medium">Receipt #{payment.id}</p>
                                                <p className="text-sm text-muted-foreground">
                                                    {formatDate(payment.payment_date)}
                                                </p>
                                                <p className="text-xs text-muted-foreground">
                                                    {payment.payment_fund.name}
                                                </p>
                                            </div>
                                            <div className="font-bold text-green-600">
                                                {formatCurrency(payment.total_amount)}
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            </CardContent>
                        </Card>
                    )}
                </div>
            </AppLayout>
        );
    }

    // Administrator Dashboard
    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Admin Dashboard" />
            <div className="space-y-6">
                {/* Admin Welcome */}
                <div className="bg-gradient-to-r from-purple-600 to-pink-600 rounded-lg p-6 text-white">
                    <h1 className="text-2xl font-bold">Admin Dashboard 📊</h1>
                    <p className="text-purple-100 mt-1">System overview and key metrics</p>
                </div>

                {/* Key Stats */}
                <div className="grid grid-cols-1 md:grid-cols-4 gap-6">
                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">Total Students</CardTitle>
                            <span className="text-2xl">👥</span>
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold">{stats?.totalStudents || 0}</div>
                            <p className="text-xs text-muted-foreground">
                                {stats?.activeStudents || 0} active
                            </p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">Outstanding Fees</CardTitle>
                            <span className="text-2xl">💰</span>
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-red-600 dark:text-red-400">
                                {formatCurrency(stats?.totalOutstanding || 0)}
                            </div>
                            <p className="text-xs text-muted-foreground">
                                Total owed by students
                            </p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">This Month</CardTitle>
                            <span className="text-2xl">📈</span>
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-green-600 dark:text-green-400">
                                {formatCurrency(stats?.thisMonthPayments || 0)}
                            </div>
                            <p className="text-xs text-muted-foreground">
                                Payments received
                            </p>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader className="flex flex-row items-center justify-between space-y-0 pb-2">
                            <CardTitle className="text-sm font-medium">Overdue Invoices</CardTitle>
                            <span className="text-2xl">⚠️</span>
                        </CardHeader>
                        <CardContent>
                            <div className="text-2xl font-bold text-orange-600 dark:text-orange-400">
                                {overdueInvoices?.length || 0}
                            </div>
                            <p className="text-xs text-muted-foreground">
                                Require attention
                            </p>
                        </CardContent>
                    </Card>
                </div>

                <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    {/* Recent Payments */}
                    <Card>
                        <CardHeader>
                            <CardTitle>Recent Payments</CardTitle>
                            <CardDescription>Latest payments received</CardDescription>
                        </CardHeader>
                        <CardContent>
                            {recentPayments && recentPayments.length > 0 ? (
                                <div className="space-y-4">
                                    {recentPayments.map((payment) => (
                                        <div key={payment.id} className="flex items-center justify-between">
                                            <div>
                                                <p className="font-medium">{payment.student.name}</p>
                                                <p className="text-sm text-muted-foreground">
                                                    {payment.student.identity_number} • {payment.payment_fund.name}
                                                </p>
                                                <p className="text-xs text-muted-foreground">
                                                    {formatDate(payment.payment_date)}
                                                </p>
                                            </div>
                                            <div className="font-bold text-green-600">
                                                {formatCurrency(payment.total_amount)}
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            ) : (
                                <p className="text-muted-foreground">No recent payments</p>
                            )}
                        </CardContent>
                    </Card>

                    {/* Overdue Invoices */}
                    <Card>
                        <CardHeader>
                            <CardTitle>Overdue Invoices</CardTitle>
                            <CardDescription>Invoices past due date</CardDescription>
                        </CardHeader>
                        <CardContent>
                            {overdueInvoices && overdueInvoices.length > 0 ? (
                                <div className="space-y-4">
                                    {overdueInvoices.map((invoice) => (
                                        <div key={invoice.id} className="flex items-center justify-between">
                                            <div>
                                                <p className="font-medium">{invoice.student.name}</p>
                                                <p className="text-sm text-muted-foreground">
                                                    {invoice.student.identity_number}
                                                </p>
                                                <p className="text-xs text-red-600">
                                                    Due: {formatDate(invoice.due_date)}
                                                </p>
                                            </div>
                                            <div className="font-bold text-red-600">
                                                {formatCurrency(invoice.total_amount)}
                                            </div>
                                        </div>
                                    ))}
                                </div>
                            ) : (
                                <p className="text-muted-foreground">No overdue invoices</p>
                            )}
                        </CardContent>
                    </Card>
                </div>

                {/* Monthly Collections Chart */}
                {monthlyCollections && monthlyCollections.length > 0 && (
                    <Card>
                        <CardHeader>
                            <CardTitle>Monthly Collections</CardTitle>
                            <CardDescription>Payment collections by month</CardDescription>
                        </CardHeader>
                        <CardContent>
                            <div className="space-y-2">
                                {monthlyCollections.map((month) => (
                                    <div key={month.month} className="flex items-center justify-between p-2 border rounded">
                                        <span className="font-medium">{month.month}</span>
                                        <span className="font-bold text-blue-600">
                                            {formatCurrency(month.total)}
                                        </span>
                                    </div>
                                ))}
                            </div>
                        </CardContent>
                    </Card>
                )}
            </div>
        </AppLayout>
    );
}