import type { User } from './auth';

export type Comment = {
    id: number;
    user_id: number;
    body: string;
    created_at: string;
    updated_at: string;
    user: User;
};

export type CommentPage = {
    data: Comment[];
    current_page: number;
    last_page: number;
    per_page: number;
    total: number;
    from: number | null;
    to: number | null;
};
