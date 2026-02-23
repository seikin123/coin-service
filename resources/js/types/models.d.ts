declare namespace App.Models {
    interface User {
        id: number;
        name: string;
        email: string;
        email_verified_at?: string;
        referral_code?: string;
        point_balance?: number;
        created_at: string;
        updated_at: string;
    }
}
