const INDONESIAN_MONTHS = [
    'Januari',
    'Februari',
    'Maret',
    'April',
    'Mei',
    'Juni',
    'Juli',
    'Agustus',
    'September',
    'Oktober',
    'November',
    'Desember',
];

/**
 * Format an ISO timestamp to a relative Indonesian string
 * (e.g. "2 jam yang lalu", "3 hari yang lalu") or an absolute date.
 */
export function formatRelativeTime(iso: string | Date): string {
    const now = new Date();
    const then = typeof iso === 'string' ? new Date(iso) : iso;
    const seconds = Math.floor((now.getTime() - then.getTime()) / 1000);

    if (seconds < 45) {
        return 'baru saja';
    }
    const minutes = Math.floor(seconds / 60);
    if (minutes < 45) {
        return `${minutes} menit yang lalu`;
    }
    const hours = Math.floor(minutes / 60);
    if (hours < 24) {
        return `${hours} jam yang lalu`;
    }
    const days = Math.floor(hours / 24);
    if (days < 7) {
        return `${days} hari yang lalu`;
    }

    const day = then.getDate();
    const month = INDONESIAN_MONTHS[then.getMonth()];
    const year = then.getFullYear();
    return `${day} ${month} ${year}`;
}

/**
 * Format an ISO timestamp to an absolute Indonesian date
 * (e.g. "12 Desember 2026").
 */
export function formatDate(iso: string | Date): string {
    const d = typeof iso === 'string' ? new Date(iso) : iso;
    const day = d.getDate();
    const month = INDONESIAN_MONTHS[d.getMonth()];
    const year = d.getFullYear();
    return `${day} ${month} ${year}`;
}
