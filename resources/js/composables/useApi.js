import { useToastStore } from '@/stores/toast';

export function useApi() {
    const toast = useToastStore();

    async function get(url, params = {}) {
        const { data } = await window.axios.get(url, { params });
        return data;
    }

    async function post(url, body = {}) {
        const { data } = await window.axios.post(url, body);
        return data;
    }

    async function put(url, body = {}) {
        const { data } = await window.axios.put(url, body);
        return data;
    }

    async function del(url) {
        const { data } = await window.axios.delete(url);
        return data;
    }

    async function handle(action, successMessage) {
        try {
            const result = await action();
            if (successMessage) {
                toast.success(successMessage);
            }
            return result;
        } catch (err) {
            const message = err.response?.data?.message
                || Object.values(err.response?.data?.errors || {}).flat().join(', ')
                || 'Произошла ошибка';
            toast.error(message);
            throw err;
        }
    }

    return { get, post, put, del, handle };
}
