import { Link, router } from '@inertiajs/react';
import {
    Pagination,
    PaginationContent,
    PaginationItem,
    PaginationLink,
    PaginationNext,
    PaginationPrevious,
    PaginationEllipsis,
} from '@/components/ui/pagination';

interface PaginationData {
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number;
    to: number;
    links: Array<{
        url: string | null;
        label: string;
        active: boolean;
    }>;
}

interface PaginationLinksProps {
    data: PaginationData;
    preserveScroll?: boolean;
    className?: string;
    preserveFilters?: boolean;
}

export default function PaginationLinks({ data, preserveScroll = true, className, preserveFilters = true }: PaginationLinksProps) {
    if (!data || data.last_page <= 1) {
        return null;
    }

    const { current_page, last_page, from, to, total } = data;

    // Get current URL params to preserve filters
    const currentUrl = new URL(window.location.href);
    const currentParams = Object.fromEntries(currentUrl.searchParams.entries());
    
    // Build pagination URL with filters preserved
    const buildPaginationUrl = (page: number) => {
        const params = preserveFilters ? { ...currentParams } : {};
        params.page = page.toString();
        
        const queryString = new URLSearchParams(params).toString();
        return `${currentUrl.pathname}${queryString ? `?${queryString}` : ''}`;
    };

    // Generate page numbers to show
    const getPageNumbers = () => {
        const pages: (number | string)[] = [];
        const maxVisiblePages = 7;
        
        if (last_page <= maxVisiblePages) {
            // Show all pages if total is small
            for (let i = 1; i <= last_page; i++) {
                pages.push(i);
            }
        } else {
            // Always show first page
            pages.push(1);
            
            if (current_page > 3) {
                pages.push('ellipsis-start');
            }
            
            // Show pages around current page
            const start = Math.max(2, current_page - 1);
            const end = Math.min(last_page - 1, current_page + 1);
            
            for (let i = start; i <= end; i++) {
                if (!pages.includes(i)) {
                    pages.push(i);
                }
            }
            
            if (current_page < last_page - 2) {
                pages.push('ellipsis-end');
            }
            
            // Always show last page
            if (last_page > 1) {
                pages.push(last_page);
            }
        }
        
        return pages;
    };

    const pageNumbers = getPageNumbers();

    return (
        <div className={className}>
            {/* Results info */}
            <div className="text-sm text-muted-foreground mb-6 text-center">
                Showing <span className="font-medium text-foreground">{from}</span> to <span className="font-medium text-foreground">{to}</span> of <span className="font-medium text-foreground">{total}</span> results
            </div>
            
            {/* Pagination */}
            <Pagination>
                <PaginationContent className="gap-3">
                    {/* Previous button */}
                    <PaginationItem>
                        {current_page > 1 ? (
                            <Link
                                href={buildPaginationUrl(current_page - 1)}
                                preserveScroll={preserveScroll}
                            >
                                <PaginationPrevious className="h-9 text-sm font-medium bg-background border border-input hover:bg-accent hover:text-accent-foreground transition-colors min-w-[80px]" />
                            </Link>
                        ) : (
                            <PaginationPrevious className="h-9 text-sm font-medium bg-background border border-input pointer-events-none opacity-50 min-w-[80px]" />
                        )}
                    </PaginationItem>

                    {/* Page numbers */}
                    {pageNumbers.map((page, index) => (
                        <PaginationItem key={index}>
                            {typeof page === 'string' ? (
                                <PaginationEllipsis className="w-9 h-9 text-muted-foreground" />
                            ) : (
                                <Link
                                    href={buildPaginationUrl(page)}
                                    preserveScroll={preserveScroll}
                                >
                                    <PaginationLink 
                                        isActive={page === current_page}
                                        className={`h-9 w-9 text-sm font-medium transition-colors border ${
                                            page === current_page 
                                                ? 'bg-primary text-primary-foreground border-primary hover:bg-primary/90' 
                                                : 'bg-background border-input hover:bg-accent hover:text-accent-foreground'
                                        }`}
                                    >
                                        {page}
                                    </PaginationLink>
                                </Link>
                            )}
                        </PaginationItem>
                    ))}

                    {/* Next button */}
                    <PaginationItem>
                        {current_page < last_page ? (
                            <Link
                                href={buildPaginationUrl(current_page + 1)}
                                preserveScroll={preserveScroll}
                            >
                                <PaginationNext className="h-9 text-sm font-medium bg-background border border-input hover:bg-accent hover:text-accent-foreground transition-colors min-w-[68px]" />
                            </Link>
                        ) : (
                            <PaginationNext className="h-9 text-sm font-medium bg-background border border-input pointer-events-none opacity-50 min-w-[68px]" />
                        )}
                    </PaginationItem>
                </PaginationContent>
            </Pagination>
        </div>
    );
}