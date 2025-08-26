import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router } from '@inertiajs/react';
import { ArrowLeft, Edit, Trash2 } from 'lucide-react';

interface PropertyCategory {
    id: number;
    name: string;
    slug: string;
    icon: string | null;
    sort_order: number;
    is_active: boolean;
    created_at: string;
    updated_at: string;
}

interface Props {
    propertyCategory: PropertyCategory;
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/admin/dashboard',
    },
    {
        title: 'Property Categories',
        href: '/admin/property-categories',
    },
    {
        title: 'View',
        href: '#',
    },
];

export default function Show({ propertyCategory }: Props) {
    const handleDelete = () => {
        if (propertyCategory?.id && confirm(`Are you sure you want to delete ${propertyCategory.name}?`)) {
            router.delete(`/admin/property-categories/${propertyCategory.id}`);
        }
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`Property Category: ${propertyCategory?.name || 'Unknown'}`} />
            
            <div className="flex h-full flex-1 flex-col gap-4 p-4">
                <div className="flex items-center justify-between">
                    <div className="flex items-center gap-4">
                        <Button variant="ghost" size="sm" onClick={() => window.history.back()}>
                            <ArrowLeft className="h-4 w-4" />
                        </Button>
                        <div>
                            <h1 className="text-2xl font-bold">{propertyCategory?.name || 'Unknown Property Category'}</h1>
                            <p className="text-muted-foreground">Property category details</p>
                        </div>
                    </div>
                    
                    <div className="flex gap-2">
                        {propertyCategory?.id && (
                            <Link href={`/admin/property-categories/${propertyCategory.id}/edit`}>
                                <Button variant="outline">
                                    <Edit className="mr-2 h-4 w-4" />
                                    Edit
                                </Button>
                            </Link>
                        )}
                        <Button variant="destructive" onClick={handleDelete}>
                            <Trash2 className="mr-2 h-4 w-4" />
                            Delete
                        </Button>
                    </div>
                </div>

                <div className="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <Card>
                        <CardHeader>
                            <CardTitle>Basic Information</CardTitle>
                            <CardDescription>
                                Core property category details and settings.
                            </CardDescription>
                        </CardHeader>
                        <CardContent className="space-y-4">
                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="text-sm font-medium text-muted-foreground">Category Name</label>
                                    <p className="text-lg font-medium">{propertyCategory?.name || 'N/A'}</p>
                                </div>
                                <div>
                                    <label className="text-sm font-medium text-muted-foreground">Slug</label>
                                    <p className="font-mono text-lg">{propertyCategory?.slug || 'N/A'}</p>
                                </div>
                            </div>

                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="text-sm font-medium text-muted-foreground">Icon</label>
                                    <div className="flex items-center gap-2">
                                        {propertyCategory?.icon ? (
                                            <div className="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center">
                                                <span className="text-sm">{propertyCategory.icon}</span>
                                            </div>
                                        ) : (
                                            <div className="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-xs text-gray-500">
                                                N/A
                                            </div>
                                        )}
                                        <span className="text-lg">{propertyCategory?.icon || 'N/A'}</span>
                                    </div>
                                </div>
                                <div>
                                    <label className="text-sm font-medium text-muted-foreground">Sort Order</label>
                                    <p className="text-lg">{propertyCategory?.sort_order}</p>
                                </div>
                            </div>

                            <div>
                                <label className="text-sm font-medium text-muted-foreground">Status</label>
                                <div className="mt-1">
                                    <Badge variant={propertyCategory?.is_active ? "default" : "destructive"}>
                                        {propertyCategory?.is_active ? "Active" : "Inactive"}
                                    </Badge>
                                </div>
                            </div>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Metadata</CardTitle>
                            <CardDescription>
                                Timestamps and additional information.
                            </CardDescription>
                        </CardHeader>
                        <CardContent className="space-y-4">
                            <div>
                                <label className="text-sm font-medium text-muted-foreground">ID</label>
                                <p className="font-mono text-lg">{propertyCategory?.id}</p>
                            </div>

                            <div>
                                <label className="text-sm font-medium text-muted-foreground">Created At</label>
                                <p className="text-lg">
                                    {propertyCategory?.created_at ? 
                                        new Date(propertyCategory.created_at).toLocaleString() : 'N/A'
                                    }
                                </p>
                            </div>

                            <div>
                                <label className="text-sm font-medium text-muted-foreground">Updated At</label>
                                <p className="text-lg">
                                    {propertyCategory?.updated_at ? 
                                        new Date(propertyCategory.updated_at).toLocaleString() : 'N/A'
                                    }
                                </p>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </AppLayout>
    );
}