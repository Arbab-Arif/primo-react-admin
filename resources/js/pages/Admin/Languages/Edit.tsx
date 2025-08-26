import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Input } from '@/components/ui/input';
import { Label } from '@/components/ui/label';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { Checkbox } from '@/components/ui/checkbox';
import InputError from '@/components/input-error';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem } from '@/types';
import { Head, router } from '@inertiajs/react';
import { ArrowLeft, Upload, X } from 'lucide-react';
import axios from 'axios';
import { useState } from 'react';

interface Direction {
    value: string;
    label: string;
}

interface Language {
    id: number;
    code: string;
    name: string;
    native_name: string;
    flag: string | null;
    flag_file: string | null;
    direction: Direction;
    is_default: boolean;
    is_active: boolean;
    sort_order: number;
    created_at: string;
    updated_at: string;
}

interface Props {
    language: Language;
    directions: Direction[];
}

interface FormData {
    code: string;
    name: string;
    native_name: string;
    flag: File | null;
    direction: string;
    is_default: boolean;
    is_active: boolean;
    sort_order: number;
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
        title: 'Edit',
        href: '#',
    },
];

export default function Edit({ language, directions }: Props) {
    const [data, setData] = useState<FormData>({
        code: language.code || '',
        name: language.name || '',
        native_name: language.native_name || '',
        flag: null,
        direction: language.direction?.value || 'ltr',
        is_default: language.is_default || false,
        is_active: language.is_active !== false,
        sort_order: language.sort_order || 0,
    });

    const [processing, setProcessing] = useState(false);
    const [errors, setErrors] = useState<any>({});

    const handleSubmit = async (e: React.FormEvent) => {
        e.preventDefault();
        setProcessing(true);
        setErrors({});

        try {
            const formData = new FormData();
            formData.append('_method', 'PUT');
            formData.append('_token', document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '');
            formData.append('code', data.code);
            formData.append('name', data.name);
            formData.append('native_name', data.native_name);
            formData.append('direction', data.direction);
            formData.append('is_default', data.is_default ? '1' : '0');
            formData.append('is_active', data.is_active ? '1' : '0');
            formData.append('sort_order', data.sort_order.toString());

            if (data.flag) {
                formData.append('flag', data.flag);
            }

            await axios.post(`/admin/languages/${language.id}`, formData, {
                headers: {
                    'Content-Type': 'multipart/form-data',
                },
            });

            router.visit('/admin/languages', {
                only: ['languages'],
                preserveState: false,
            });
        } catch (error: any) {
            if (error.response?.data?.errors) {
                setErrors(error.response.data.errors);
            }
        } finally {
            setProcessing(false);
        }
    };

    const updateData = (key: keyof FormData, value: any) => {
        setData(prev => ({ ...prev, [key]: value }));
    };

    const handleFlagChange = (e: React.ChangeEvent<HTMLInputElement>) => {
        const file = e.target.files?.[0];
        if (file) {
            updateData('flag', file);
        }
    };

    const removeFlagFile = () => {
        updateData('flag', null);
        const fileInput = document.getElementById('flag') as HTMLInputElement;
        if (fileInput) fileInput.value = '';
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title={`Edit ${language?.name || 'Language'}`} />

            <div className="flex h-full flex-1 flex-col gap-4 p-4">
                <div className="flex items-center gap-4">
                    <Button variant="ghost" size="sm" onClick={() => window.history.back()}>
                        <ArrowLeft className="h-4 w-4" />
                    </Button>
                    <div>
                        <h1 className="text-2xl font-bold">Edit Language</h1>
                        <p className="text-muted-foreground">Update {language?.name || 'language'} settings</p>
                    </div>
                </div>

                <Card className="w-full">
                    <CardHeader>
                        <CardTitle>Language Information</CardTitle>
                        <CardDescription>
                            Update the language details.
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <form onSubmit={handleSubmit} className="space-y-6">
                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div className="space-y-2">
                                    <Label htmlFor="code">Language Code *</Label>
                                    <Input
                                        id="code"
                                        value={data.code}
                                        onChange={(e) => updateData('code', e.target.value)}
                                        placeholder="en, ar, fr_CA"
                                        className={errors.code ? 'border-red-500' : ''}
                                    />
                                    <InputError message={errors.code} />
                                    <p className="text-sm text-muted-foreground">
                                        Use ISO 639-1 codes (e.g., en, ar) or locale codes (e.g., en_US, fr_CA)
                                    </p>
                                </div>

                                <div className="space-y-2">
                                    <Label htmlFor="direction">Text Direction *</Label>
                                    <Select
                                        value={data.direction}
                                        onValueChange={(value) => updateData('direction', value)}
                                    >
                                        <SelectTrigger className={errors.direction ? 'border-red-500' : ''}>
                                            <SelectValue placeholder="Select direction" />
                                        </SelectTrigger>
                                        <SelectContent>
                                            {directions.map((direction) => (
                                                <SelectItem key={direction.value} value={direction.value}>
                                                    {direction.label}
                                                </SelectItem>
                                            ))}
                                        </SelectContent>
                                    </Select>
                                    <InputError message={errors.direction} />
                                </div>
                            </div>

                            <div className="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div className="space-y-2">
                                    <Label htmlFor="name">English Name *</Label>
                                    <Input
                                        id="name"
                                        value={data.name}
                                        onChange={(e) => updateData('name', e.target.value)}
                                        placeholder="English"
                                        className={errors.name ? 'border-red-500' : ''}
                                    />
                                    <InputError message={errors.name} />
                                </div>

                                <div className="space-y-2">
                                    <Label htmlFor="native_name">Native Name *</Label>
                                    <Input
                                        id="native_name"
                                        value={data.native_name}
                                        onChange={(e) => updateData('native_name', e.target.value)}
                                        placeholder="English"
                                        className={errors.native_name ? 'border-red-500' : ''}
                                    />
                                    <InputError message={errors.native_name} />
                                    <p className="text-sm text-muted-foreground">
                                        How the language name appears in its own script
                                    </p>
                                </div>
                            </div>

                            {/* Flag Upload */}
                            <div className="space-y-2">
                                <Label htmlFor="flag">Flag Image</Label>
                                <div className="space-y-2">
                                    {/* Current flag display */}
                                    {language.flag && !data.flag && (
                                        <div className="flex items-center gap-2">
                                            <img
                                                src={language.flag}
                                                alt={`${language.name} flag`}
                                                className="w-12 h-8 object-cover rounded border"
                                            />
                                            <span className="text-sm text-muted-foreground">Current flag</span>
                                        </div>
                                    )}

                                    {/* New flag preview */}
                                    {data.flag ? (
                                        <div className="flex items-center gap-4">
                                            <div className="flex items-center gap-2">
                                                <img
                                                    src={URL.createObjectURL(data.flag)}
                                                    alt="New flag preview"
                                                    className="w-12 h-8 object-cover rounded border"
                                                />
                                                <span className="text-sm text-muted-foreground">{data.flag.name}</span>
                                            </div>
                                            <Button
                                                type="button"
                                                variant="outline"
                                                size="sm"
                                                onClick={removeFlagFile}
                                            >
                                                <X className="h-4 w-4" />
                                                Remove
                                            </Button>
                                        </div>
                                    ) : (
                                        <div className="flex items-center gap-4">
                                            <Input
                                                id="flag"
                                                type="file"
                                                accept="image/*,.svg"
                                                onChange={handleFlagChange}
                                                className="hidden"
                                            />
                                            <Button
                                                type="button"
                                                variant="outline"
                                                onClick={() => document.getElementById('flag')?.click()}
                                            >
                                                <Upload className="h-4 w-4 mr-2" />
                                                {language.flag ? 'Change Flag' : 'Upload Flag'}
                                            </Button>
                                        </div>
                                    )}
                                </div>
                                <InputError message={errors.flag} />
                                <p className="text-sm text-muted-foreground">
                                    Upload a new flag image for this language (optional)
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

                            <div className="space-y-4">
                                <div className="flex items-center space-x-2">
                                    <Checkbox
                                        id="is_active"
                                        checked={data.is_active}
                                        onCheckedChange={(checked) => updateData('is_active', !!checked)}
                                    />
                                    <Label htmlFor="is_active">Active</Label>
                                </div>

                                <div className="flex items-center space-x-2">
                                    <Checkbox
                                        id="is_default"
                                        checked={data.is_default}
                                        onCheckedChange={(checked) => updateData('is_default', !!checked)}
                                    />
                                    <Label htmlFor="is_default">Default Language</Label>
                                </div>
                            </div>

                            <div className="flex gap-2">
                                <Button type="submit" disabled={processing}>
                                    {processing ? 'Updating...' : 'Update Language'}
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
