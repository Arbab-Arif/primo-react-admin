import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, Link, router } from '@inertiajs/react';
import { ArrowLeft, Edit, Trash2 } from 'lucide-react';

interface Direction {
    value: string;
    label: string;
}

interface Language {
    id: number;
    code: string;
    name: string;
    native_name: string;
    direction: Direction;
    is_default: boolean;
    is_active: boolean;
    sort_order: number;
    created_at: string;
    updated_at: string;
}

interface Props {
    language: Language;
}

const breadcrumbs: BreadcrumbItem[] = [
    {
        title: 'Dashboard',
        href: '/admin/dashboard',
    },
    {
        title: 'Languages',
        href: '/admin/languages',
    },
    {
        title: 'View',
        href: '#',
    },
];

export default function Show({ language }: Props) {
    console.log('Show page props:', { language });
    
    const handleDelete = () => {
        if (language?.id && confirm(`Are you sure you want to delete ${language.name}?`)) {
            router.delete(`/admin/languages/${language.id}`);
        }
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`Language: ${language?.name || 'Unknown'}`} />
            
            <div className="flex h-full flex-1 flex-col gap-4 p-4">
                <div className="flex items-center justify-between">
                    <div className="flex items-center gap-4">
                        <Button variant="ghost" size="sm" onClick={() => window.history.back()}>
                            <ArrowLeft className="h-4 w-4" />
                        </Button>
                        <div>
                            <h1 className="text-2xl font-bold">{language?.name || 'Unknown Language'}</h1>
                            <p className="text-muted-foreground">{language?.native_name || ''}</p>
                        </div>
                    </div>
                    
                    <div className="flex gap-2">
                        {language?.id && (
                            <Link href={`/admin/languages/${language.id}/edit`}>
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
                                Core language details and settings.
                            </CardDescription>
                        </CardHeader>
                        <CardContent className="space-y-4">
                            <div className="grid grid-cols-2 gap-4">
                                <div>
                                    <label className="text-sm font-medium text-muted-foreground">Language Code</label>
                                    <p className="font-mono text-lg">{language?.code || 'N/A'}</p>
                                </div>
                                <div>
                                    <label className="text-sm font-medium text-muted-foreground">Text Direction</label>
                                    <p className="flex items-center gap-2">
                                        <Badge variant="outline">{language?.direction?.label || 'N/A'}</Badge>
                                    </p>
                                </div>
                            </div>

                            <div className="grid grid-cols-1 gap-4">
                                <div>
                                    <label className="text-sm font-medium text-muted-foreground">English Name</label>
                                    <p className="text-lg">{language?.name || 'N/A'}</p>
                                </div>
                                <div>
                                    <label className="text-sm font-medium text-muted-foreground">Native Name</label>
                                    <p className="text-lg">{language?.native_name || 'N/A'}</p>
                                </div>
                            </div>

                            <div>
                                <label className="text-sm font-medium text-muted-foreground">Sort Order</label>
                                <p className="text-lg">{language?.sort_order || 0}</p>
                            </div>
                        </CardContent>
                    </Card>

                    <Card>
                        <CardHeader>
                            <CardTitle>Status & Settings</CardTitle>
                            <CardDescription>
                                Language status and configuration options.
                            </CardDescription>
                        </CardHeader>
                        <CardContent className="space-y-4">
                            <div>
                                <label className="text-sm font-medium text-muted-foreground">Status</label>
                                <div className="flex gap-2 mt-1">
                                    {language?.is_active ? (
                                        <Badge variant="default">Active</Badge>
                                    ) : (
                                        <Badge variant="destructive">Inactive</Badge>
                                    )}
                                    {language?.is_default && (
                                        <Badge variant="secondary">Default</Badge>
                                    )}
                                </div>
                            </div>

                            <div>
                                <label className="text-sm font-medium text-muted-foreground">Created</label>
                                <p className="text-sm">{language?.created_at ? new Date(language.created_at).toLocaleDateString() : 'N/A'}</p>
                            </div>

                            <div>
                                <label className="text-sm font-medium text-muted-foreground">Last Updated</label>
                                <p className="text-sm">{language?.updated_at ? new Date(language.updated_at).toLocaleDateString() : 'N/A'}</p>
                            </div>
                        </CardContent>
                    </Card>
                </div>
            </div>
        </AppLayout>
    );
}