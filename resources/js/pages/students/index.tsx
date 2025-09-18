import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router } from '@inertiajs/react';
import { useState } from 'react';

const breadcrumbs: BreadcrumbItem[] = [
    { title: 'Dashboard', href: '/dashboard' },
    { title: 'Students', href: '/students' },
];

interface Student {
    id: number;
    identity_number: string;
    name: string;
    email: string;
    phone?: string;
    program?: string;
    status: string;
    balance: number;
    created_at: string;
}

interface PaginationData {
    data: Student[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number;
    to: number;
}

interface Props {
    students: PaginationData;
    filters: {
        search: string;
        status: string;
    };
    [key: string]: unknown;
}

export default function StudentsIndex({ students, filters }: Props) {
    const [search, setSearch] = useState(filters.search);
    const [status, setStatus] = useState(filters.status);

    const handleSearch = (e: React.FormEvent) => {
        e.preventDefault();
        router.get('/students', { search, status }, { preserveState: true });
    };

    const formatCurrency = (amount: number) => {
        return new Intl.NumberFormat('en-MY', {
            style: 'currency',
            currency: 'MYR',
        }).format(amount);
    };

    const getStatusBadge = (status: string) => {
        const styles = {
            active: 'bg-green-100 text-green-800 dark:bg-green-900 dark:text-green-200',
            inactive: 'bg-gray-100 text-gray-800 dark:bg-gray-900 dark:text-gray-200',
            graduated: 'bg-blue-100 text-blue-800 dark:bg-blue-900 dark:text-blue-200',
        };
        
        return (
            <span className={`inline-block px-2 py-1 text-xs font-medium rounded-full ${styles[status as keyof typeof styles] || styles.inactive}`}>
                {status.charAt(0).toUpperCase() + status.slice(1)}
            </span>
        );
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Students" />
            
            <div className="space-y-6">
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-2xl font-bold">Students</h1>
                        <p className="text-muted-foreground">Manage student records and information</p>
                    </div>
                    <Link href="/students/create">
                        <Button>Add New Student</Button>
                    </Link>
                </div>

                <Card>
                    <CardHeader>
                        <CardTitle>Filter Students</CardTitle>
                        <CardDescription>Search and filter student records</CardDescription>
                    </CardHeader>
                    <CardContent>
                        <form onSubmit={handleSearch} className="flex gap-4">
                            <Input
                                placeholder="Search by name, ID, email, or program..."
                                value={search}
                                onChange={(e) => setSearch(e.target.value)}
                                className="flex-1"
                            />
                            <Select value={status} onValueChange={setStatus}>
                                <SelectTrigger className="w-32">
                                    <SelectValue placeholder="Status" />
                                </SelectTrigger>
                                <SelectContent>
                                    <SelectItem value="">All</SelectItem>
                                    <SelectItem value="active">Active</SelectItem>
                                    <SelectItem value="inactive">Inactive</SelectItem>
                                    <SelectItem value="graduated">Graduated</SelectItem>
                                </SelectContent>
                            </Select>
                            <Button type="submit">Search</Button>
                        </form>
                    </CardContent>
                </Card>

                <Card>
                    <CardHeader>
                        <CardTitle>Student Records</CardTitle>
                        <CardDescription>
                            Showing {students.from} to {students.to} of {students.total} students
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        {students.data.length > 0 ? (
                            <div className="overflow-x-auto">
                                <table className="w-full">
                                    <thead>
                                        <tr className="border-b">
                                            <th className="text-left p-2">Student</th>
                                            <th className="text-left p-2">ID Number</th>
                                            <th className="text-left p-2">Program</th>
                                            <th className="text-left p-2">Status</th>
                                            <th className="text-right p-2">Balance</th>
                                            <th className="text-center p-2">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        {students.data.map((student) => (
                                            <tr key={student.id} className="border-b hover:bg-muted/50">
                                                <td className="p-2">
                                                    <div>
                                                        <div className="font-medium">{student.name}</div>
                                                        <div className="text-sm text-muted-foreground">{student.email}</div>
                                                        {student.phone && (
                                                            <div className="text-xs text-muted-foreground">{student.phone}</div>
                                                        )}
                                                    </div>
                                                </td>
                                                <td className="p-2 font-mono text-sm">{student.identity_number}</td>
                                                <td className="p-2 text-sm">{student.program || 'Not specified'}</td>
                                                <td className="p-2">{getStatusBadge(student.status)}</td>
                                                <td className={`p-2 text-right font-medium ${student.balance > 0 ? 'text-red-600 dark:text-red-400' : 'text-green-600 dark:text-green-400'}`}>
                                                    {formatCurrency(student.balance)}
                                                </td>
                                                <td className="p-2 text-center">
                                                    <div className="flex justify-center gap-2">
                                                        <Link href={`/students/${student.id}`}>
                                                            <Button variant="outline" size="sm">View</Button>
                                                        </Link>
                                                        <Link href={`/students/${student.id}/edit`}>
                                                            <Button variant="outline" size="sm">Edit</Button>
                                                        </Link>
                                                    </div>
                                                </td>
                                            </tr>
                                        ))}
                                    </tbody>
                                </table>
                            </div>
                        ) : (
                            <div className="text-center py-8">
                                <p className="text-muted-foreground">No students found matching your criteria.</p>
                                <Link href="/students/create" className="mt-4">
                                    <Button>Add First Student</Button>
                                </Link>
                            </div>
                        )}
                    </CardContent>
                </Card>

                {/* Pagination */}
                {students.last_page > 1 && (
                    <div className="flex justify-center gap-2">
                        {Array.from({ length: students.last_page }, (_, i) => i + 1).map((page) => (
                            <Link
                                key={page}
                                href={`/students?page=${page}&search=${search}&status=${status}`}
                                className={`px-3 py-2 text-sm border rounded ${
                                    page === students.current_page
                                        ? 'bg-primary text-primary-foreground'
                                        : 'bg-background hover:bg-muted'
                                }`}
                            >
                                {page}
                            </Link>
                        ))}
                    </div>
                )}
            </div>
        </AppLayout>
    );
}