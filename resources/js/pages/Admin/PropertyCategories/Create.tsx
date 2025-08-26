import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Checkbox } from '@/components/ui/checkbox';
import InputError from '@/components/input-error';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/react';
import { ArrowLeft } from 'lucide-react';
import axios from 'axios';
import { useState } from 'react';

interface FormData {
    name: string;
    slug: string;
    icon: string;
    sort_order: number;
    is_active: boolean;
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
        title: 'Create',
        href: '/admin/property-categories/create',
    },
];

export default function Create() {
    const [data, setData] = useState<FormData>({
        name: '',
        slug: '',
        icon: '',
        sort_order: 0,
        is_active: true,
    });
    
    const [processing, setProcessing] = useState(false);
    const [errors, setErrors] = useState<any>({});

    const handleSubmit = async (e: React.FormEvent) => {
        e.preventDefault();
        setProcessing(true);
        setErrors({});

        try {
            const formData = new FormData();
            formData.append('_token', document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '');
            formData.append('name', data.name);
            formData.append('slug', data.slug);
            formData.append('icon', data.icon);
            formData.append('sort_order', data.sort_order.toString());
            formData.append('is_active', data.is_active ? '1' : '0');

            await axios.post('/admin/property-categories', formData, {
                headers: {
                    'Content-Type': 'multipart/form-data',
                },
            });

            router.visit('/admin/property-categories');
        } catch (error: any) {
            if (error.response?.data?.errors) {
                setErrors(error.response.data.errors);
            }
        } finally {
            setProcessing(false);
        }
    };

    const updateData = (key: keyof FormData, value: any) => {
        setData(prev => {
            const updated = { ...prev, [key]: value };
            
            // Auto-generate slug from name if slug is empty
            if (key === 'name' && !prev.slug) {
                updated.slug = value.toLowerCase()
                    .replace(/[^a-z0-9\s-]/g, '')
                    .replace(/\s+/g, '-')
                    .replace(/-+/g, '-')
                    .trim();
            }
            
            return updated;
        });
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Create Property Category" />

            <div className="flex h-full flex-1 flex-col gap-4 p-4">
                <div className="flex items-center gap-4">
                    <Button variant="ghost" size="sm" onClick={() => window.history.back()}>
                        <ArrowLeft className="h-4 w-4" />
                    </Button>
                    <div>
                        <h1 className="text-2xl font-bold">Create Property Category</h1>
                        <p className="text-muted-foreground">Add a new property category to your system</p>
                    </div>
                </div>

                <Card className="w-full">
                    <CardHeader>
                        <CardTitle>Property Category Information</CardTitle>
                        <CardDescription>
                            Fill in the details for the new property category.
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <form onSubmit={handleSubmit} className="space-y-6">
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div className="space-y-2">
                                    <Label htmlFor="name">Category Name *</Label>
                                    <Input
                                        id="name"
                                        value={data.name}
                                        onChange={(e) => updateData('name', e.target.value)}
                                        placeholder="Residential"
                                        className={errors.name ? 'border-red-500' : ''}
                                    />
                                    <InputError message={errors.name} />
                                </div>

                                <div className="space-y-2">
                                    <Label htmlFor="slug">Slug *</Label>
                                    <Input
                                        id="slug"
                                        value={data.slug}
                                        onChange={(e) => updateData('slug', e.target.value)}
                                        placeholder="residential"
                                        className={errors.slug ? 'border-red-500' : ''}
                                    />
                                    <InputError message={errors.slug} />
                                    <p className="text-sm text-muted-foreground">
                                        URL-friendly version of the name (auto-generated if left empty)
                                    </p>
                                </div>
                            </div>

                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div className="space-y-2">
                                    <Label htmlFor="icon">Icon</Label>
                                    <Input
                                        id="icon"
                                        value={data.icon}
                                        onChange={(e) => updateData('icon', e.target.value)}
                                        placeholder="home"
                                        className={errors.icon ? 'border-red-500' : ''}
                                    />
                                    <InputError message={errors.icon} />
                                    <p className="text-sm text-muted-foreground">
                                        Icon name or emoji to represent this category
                                    </p>
                                </div>

                                <div className="space-y-2">
                                    <Label htmlFor="sort_order">Sort Order</Label>
                                    <Input
                                        id="sort_order"
                                        type="number"
                                        value={data.sort_order}
                                        onChange={(e) => updateData('sort_order', parseInt(e.target.value) || 0)}
                                        min="0"
                                        className={errors.sort_order ? 'border-red-500' : ''}
                                    />
                                    <InputError message={errors.sort_order} />
                                    <p className="text-sm text-muted-foreground">
                                        Lower numbers appear first in lists
                                    </p>
                                </div>
                            </div>

                            <div className="space-y-4">
                                <div className="flex items-center space-x-2">
                                    <Checkbox
                                        id="is_active"
                                        checked={data.is_active}
                                        onCheckedChange={(checked) => updateData('is_active', !!checked)}
                                    />
                                    <Label htmlFor="is_active">Active</Label>
                                </div>
                            </div>

                            <div className="flex gap-2">
                                <Button type="submit" disabled={processing}>
                                    {processing ? 'Creating...' : 'Create Property Category'}
                                </Button>
                                <Button
                                    type="button"
                                    variant="outline"
                                    onClick={() => window.history.back()}
                                >
                                    Cancel
                                </Button>
                            </div>
                        </form>
                    </CardContent>
                </Card>
            </div>
        </AppLayout>
    );
}