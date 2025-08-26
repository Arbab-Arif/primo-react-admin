import { Head } from '@inertiajs/react';

export default function Test() {
    return (
        <div style={{ padding: '20px' }}>
            <Head title="Test Page" />
            <h1>Test Page Working!</h1>
            <p>If you can see this, Inertia is working properly.</p>
        </div>
    );
}