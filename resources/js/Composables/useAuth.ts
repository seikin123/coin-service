import { computed } from 'vue';
import { usePage } from '@inertiajs/vue3';
import type { User } from '@/types';

export function useAuth() {
    const page = usePage();

    const user = computed(() => page.props.auth?.user as User | null);
    const isLoggedIn = computed(() => !!user.value);

    return { user, isLoggedIn };
}
