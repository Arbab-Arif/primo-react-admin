import { Button } from '@/components/ui/button';
import { Card, CardContent, CardDescription, CardHeader, CardTitle } from '@/components/ui/card';
import { Badge } from '@/components/ui/badge';
import { Input } from '@/components/ui/input';
import { Select, SelectContent, SelectItem, SelectTrigger, SelectValue } from '@/components/ui/select';
import { 
    DropdownMenu, 
    DropdownMenuContent, 
    DropdownMenuItem, 
    DropdownMenuSeparator, 
    DropdownMenuTrigger 
} from '@/components/ui/dropdown-menu';
import PaginationLinks from '@/components/pagination-links';
import AppLayout from '@/layouts/app-layout';
import { type BreadcrumbItem, type PaginatedData } from '@/types';
import { Head, Link, router } from '@inertiajs/react';
import { Plus, Edit, Trash2, Eye, Power, MoreHorizontal, Search, Download, Upload, ArrowUpDown, ArrowUp, ArrowDown } from 'lucide-react';
import { useState, useEffect } from 'react';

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
    propertyCategories: PaginatedData<PropertyCategory>;
    filters?: {
        search?: string;
        sort?: string;
        direction?: string;
        per_page?: string;
    };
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
];

export default function Index({ propertyCategories, filters }: Props) {
    const [searchTerm, setSearchTerm] = useState(filters?.search || '');
    const [isSearching, setIsSearching] = useState(false);
    const [sortField, setSortField] = useState(filters?.sort || 'name');
    const [sortDirection, setSortDirection] = useState(filters?.direction || 'asc');
    const [perPage, setPerPage] = useState(filters?.per_page || '10');
    const [userInteracted, setUserInteracted] = useState(false);

    // Handle search
    useEffect(() => {
        // Skip if this is the initial load and user hasn't interacted
        if (!userInteracted && searchTerm === (filters?.search || '')) {
            return;
        }

        const timeoutId = setTimeout(() => {
            setIsSearching(true);
            const params: any = {
                sort: sortField,
                direction: sortDirection,
                per_page: perPage
            };
            
            // Only add search param if there's a search term
            if (searchTerm.trim().length > 0) {
                params.search = searchTerm.trim();
            }
            
            router.get('/admin/property-categories', params, {
                preserveState: true,
                preserveScroll: true,
                onFinish: () => setIsSearching(false),
            });
        }, 300);

        return () => clearTimeout(timeoutId);
    }, [searchTerm, userInteracted]);

    // Handle sorting
    const handleSort = (field: string) => {
        const newDirection = sortField === field && sortDirection === 'asc' ? 'desc' : 'asc';
        setSortField(field);
        setSortDirection(newDirection);
        
        router.get('/admin/property-categories', {
            search: searchTerm,
            sort: field,
            direction: newDirection,
            per_page: perPage
        }, {
            preserveState: true,
            preserveScroll: true,
        });
    };

    // Handle per page change
    const handlePerPageChange = (value: string) => {
        setPerPage(value);
        router.get('/admin/property-categories', {
            search: searchTerm,
            sort: sortField,
            direction: sortDirection,
            per_page: value
        }, {
            preserveState: true,
            preserveScroll: true,
        });
    };

    // Clear search
    const clearSearch = () => {
        setUserInteracted(true);
        setSearchTerm('');
        // The useEffect will handle the API call when searchTerm changes to ''
    };

    // Get sort icon
    const getSortIcon = (field: string) => {
        if (sortField !== field) return <ArrowUpDown className="h-4 w-4" />;
        return sortDirection === 'asc' ? <ArrowUp className="h-4 w-4" /> : <ArrowDown className="h-4 w-4" />;
    };

    if (!propertyCategories) {
        return (
            <AppLayout breadcrumbs={breadcrumbs}>
                <Head title="Property Categories" />
                <div className="p-4">
                    <h1 className="text-2xl font-bold">Property Categories</h1>
                    <p className="text-muted-foreground">No property categories data received</p>
                </div>
            </AppLayout>
        );
    }

    // Check if propertyCategories is an array (ResourceCollection) vs paginated object
    const propertyCategoriesData = Array.isArray(propertyCategories) ? propertyCategories : propertyCategories?.data;
    const paginationInfo = Array.isArray(propertyCategories) ? null : propertyCategories;

    if (!propertyCategoriesData) {
        return (
            <AppLayout breadcrumbs={breadcrumbs}>
                <Head title="Property Categories" />
                <div className="p-4">
                    <h1 className="text-2xl font-bold">Property Categories</h1>
                    <p className="text-muted-foreground">Loading property categories...</p>
                </div>
            </AppLayout>
        );
    }
    
    const handleDelete = (propertyCategory: PropertyCategory) => {
        if (confirm(`Are you sure you want to delete ${propertyCategory.name}?`)) {
            router.delete(`/admin/property-categories/${propertyCategory.id}`);
        }
    };

    const handleToggleActive = (propertyCategory: PropertyCategory) => {
        router.patch(`/admin/property-categories/${propertyCategory.id}`, {
            is_active: !propertyCategory.is_active
        });
    };

    // Export functionality
    const handleExport = () => {
        window.location.href = '/admin/property-categories/export';
    };

    // Import functionality
    const handleImportClick = () => {
        document.getElementById('import-file-input')?.click();
    };

    const handleImportFile = (event: React.ChangeEvent<HTMLInputElement>) => {
        const file = event.target.files?.[0];
        if (file) {
            const formData = new FormData();
            formData.append('file', file);
            
            router.post('/admin/property-categories/import', formData, {
                onSuccess: () => {
                    event.target.value = ''; // Reset file input
                }
            });
        }
    };

    return (
        <AppLayout breadcrumbs={breadcrumbs}>
            <Head title="Property Categories" />
            
            <div className="flex h-full flex-1 flex-col gap-4 p-4">
                <div className="flex items-center justify-between">
                    <div>
                        <h1 className="text-2xl font-bold">Property Categories</h1>
                        <p className="text-muted-foreground">Manage property categories</p>
                    </div>
                    <div className="flex items-center gap-3">
                        <Button variant="outline" onClick={handleImportClick}>
                            <Upload className="mr-2 h-4 w-4" />
                            Import
                        </Button>
                        <Button variant="outline" onClick={handleExport}>
                            <Download className="mr-2 h-4 w-4" />
                            Export
                        </Button>
                        <Link href="/admin/property-categories/create">
                            <Button>
                                <Plus className="mr-2 h-4 w-4" />
                                Add Property Category
                            </Button>
                        </Link>
                    </div>
                </div>

                {/* Search Bar and Controls */}
                <div className="flex items-center gap-4 mb-4">
                    <div className="relative flex-1 max-w-sm">
                        <Search className="absolute left-3 top-1/2 transform -translate-y-1/2 text-muted-foreground h-4 w-4" />
                        <Input
                            placeholder="Search property categories..."
                            value={searchTerm}
                            onChange={(e) => {
                                setUserInteracted(true);
                                setSearchTerm(e.target.value);
                            }}
                            className="pl-9"
                        />
                        {searchTerm && (
                            <Button
                                variant="ghost"
                                size="sm"
                                className="absolute right-1 top-1/2 transform -translate-y-1/2 h-7 w-7 p-0"
                                onClick={clearSearch}
                            >
                                ×
                            </Button>
                        )}
                    </div>
                    
                    {/* Per Page Selector */}
                    <div className="flex items-center gap-2">
                        <span className="text-sm text-muted-foreground whitespace-nowrap">Show:</span>
                        <Select value={perPage} onValueChange={handlePerPageChange}>
                            <SelectTrigger className="w-20">
                                <SelectValue />
                            </SelectTrigger>
                            <SelectContent>
                                <SelectItem value="5">5</SelectItem>
                                <SelectItem value="10">10</SelectItem>
                                <SelectItem value="25">25</SelectItem>
                                <SelectItem value="50">50</SelectItem>
                                <SelectItem value="100">100</SelectItem>
                            </SelectContent>
                        </Select>
                    </div>
                    
                    {isSearching && (
                        <div className="text-sm text-muted-foreground">Searching...</div>
                    )}
                </div>

                {/* Hidden file input for import */}
                <input
                    id="import-file-input"
                    type="file"
                    accept=".csv,.json,.xlsx"
                    style={{ display: 'none' }}
                    onChange={handleImportFile}
                />

                <Card>
                    <CardHeader>
                        <CardTitle>All Property Categories</CardTitle>
                        <CardDescription>
                            A list of all property categories in your system.
                        </CardDescription>
                    </CardHeader>
                    <CardContent>
                        <div className="overflow-x-auto">
                            <table className="w-full table-auto">
                                <thead>
                                    <tr className="border-b">
                                        <th className="text-left p-2">Icon</th>
                                        <th className="text-left p-2">
                                            <Button
                                                variant="ghost"
                                                size="sm"
                                                onClick={() => handleSort('name')}
                                                className="flex items-center gap-1 p-0 h-auto font-semibold hover:bg-transparent"
                                            >
                                                Name
                                                {getSortIcon('name')}
                                            </Button>
                                        </th>
                                        <th className="text-left p-2">
                                            <Button
                                                variant="ghost"
                                                size="sm"
                                                onClick={() => handleSort('slug')}
                                                className="flex items-center gap-1 p-0 h-auto font-semibold hover:bg-transparent"
                                            >
                                                Slug
                                                {getSortIcon('slug')}
                                            </Button>
                                        </th>
                                        <th className="text-left p-2">
                                            <Button
                                                variant="ghost"
                                                size="sm"
                                                onClick={() => handleSort('sort_order')}
                                                className="flex items-center gap-1 p-0 h-auto font-semibold hover:bg-transparent"
                                            >
                                                Sort Order
                                                {getSortIcon('sort_order')}
                                            </Button>
                                        </th>
                                        <th className="text-left p-2">
                                            <Button
                                                variant="ghost"
                                                size="sm"
                                                onClick={() => handleSort('is_active')}
                                                className="flex items-center gap-1 p-0 h-auto font-semibold hover:bg-transparent"
                                            >
                                                Status
                                                {getSortIcon('is_active')}
                                            </Button>
                                        </th>
                                        <th className="text-left p-2">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    {propertyCategoriesData && Array.isArray(propertyCategoriesData) ? propertyCategoriesData.map((propertyCategory) => (
                                        <tr key={propertyCategory.id} className="border-b hover:bg-gray-50 dark:hover:bg-gray-800">
                                            <td className="p-2">
                                                {propertyCategory.icon ? (
                                                    <div className="w-8 h-8 rounded-full bg-primary/10 flex items-center justify-center">
                                                        <span className="text-sm">{propertyCategory.icon}</span>
                                                    </div>
                                                ) : (
                                                    <div className="w-8 h-8 bg-gray-200 rounded-full flex items-center justify-center text-xs text-gray-500">
                                                        N/A
                                                    </div>
                                                )}
                                            </td>
                                            <td className="p-2 font-medium">{propertyCategory.name}</td>
                                            <td className="p-2 font-mono text-sm">{propertyCategory.slug}</td>
                                            <td className="p-2">{propertyCategory.sort_order}</td>
                                            <td className="p-2">
                                                <Badge variant={propertyCategory.is_active ? "default" : "destructive"}>
                                                    {propertyCategory.is_active ? "Active" : "Inactive"}
                                                </Badge>
                                            </td>
                                            <td className="p-2">
                                                <DropdownMenu>
                                                    <DropdownMenuTrigger asChild>
                                                        <Button size="sm" variant="ghost" className="h-8 w-8 p-0">
                                                            <MoreHorizontal className="h-4 w-4" />
                                                        </Button>
                                                    </DropdownMenuTrigger>
                                                    <DropdownMenuContent align="end" className="w-48">
                                                        <DropdownMenuItem asChild>
                                                            <Link href={`/admin/property-categories/${propertyCategory.id}`} className="flex items-center">
                                                                <Eye className="mr-2 h-4 w-4" />
                                                                View Details
                                                            </Link>
                                                        </DropdownMenuItem>
                                                        <DropdownMenuItem asChild>
                                                            <Link href={`/admin/property-categories/${propertyCategory.id}/edit`} className="flex items-center">
                                                                <Edit className="mr-2 h-4 w-4" />
                                                                Edit Category
                                                            </Link>
                                                        </DropdownMenuItem>
                                                        <DropdownMenuSeparator />
                                                        <DropdownMenuItem 
                                                            onClick={() => handleToggleActive(propertyCategory)}
                                                            className="flex items-center"
                                                        >
                                                            <Power className={`mr-2 h-4 w-4 ${propertyCategory.is_active ? 'text-green-600' : 'text-gray-400'}`} />
                                                            {propertyCategory.is_active ? 'Deactivate' : 'Activate'}
                                                        </DropdownMenuItem>
                                                        <DropdownMenuSeparator />
                                                        <DropdownMenuItem 
                                                            onClick={() => handleDelete(propertyCategory)}
                                                            className="flex items-center text-red-600 focus:text-red-600"
                                                        >
                                                            <Trash2 className="mr-2 h-4 w-4" />
                                                            Delete Category
                                                        </DropdownMenuItem>
                                                    </DropdownMenuContent>
                                                </DropdownMenu>
                                            </td>
                                        </tr>
                                    )) : (
                                        <tr>
                                            <td colSpan={6} className="p-4 text-center text-red-500">
                                                Error: Unable to load property category data
                                            </td>
                                        </tr>
                                    )}
                                </tbody>
                            </table>
                        </div>

                        {propertyCategoriesData && propertyCategoriesData.length === 0 && (
                            <div className="text-center py-8">
                                <p className="text-muted-foreground">No property categories found.</p>
                                <Link href="/admin/property-categories/create" className="mt-4 inline-block">
                                    <Button>
                                        <Plus className="mr-2 h-4 w-4" />
                                        Add Your First Property Category
                                    </Button>
                                </Link>
                            </div>
                        )}
                    </CardContent>
                </Card>

                {/* Pagination */}
                {paginationInfo && paginationInfo.last_page > 1 && (
                    <div className="mt-8 py-6 border-t border-border">
                        <PaginationLinks 
                            data={paginationInfo} 
                            className="flex flex-col items-center justify-center space-y-4"
                        />
                    </div>
                )}
            </div>
        </AppLayout>
    );
}