const API_BASE = 'api.php';

class ApiClient {
    constructor(baseUrl) {
        this.baseUrl = baseUrl;
    }

    async request(route, options = {}) {
        const url = `${this.baseUrl}?route=${encodeURIComponent(route)}`;
        const config = {
            headers: { 'Content-Type': 'application/json' },
            ...options,
        };

        try {
            const response = await fetch(url, config);
            const data = await response.json();

            if (!response.ok) {
                throw new ApiError(
                    data.message || 'Error en la petición',
                    response.status,
                    data
                );
            }

            return { ok: true, status: response.status, data };
        } catch (error) {
            if (error instanceof ApiError) throw error;
            throw new ApiError('No se pudo conectar con el servidor', 0, null);
        }
    }

    get(route) {
        return this.request(route, { method: 'GET' });
    }

    post(route, body) {
        return this.request(route, {
            method: 'POST',
            body: JSON.stringify(body),
        });
    }

    async health() {
        return this.get('health');
    }

    async getLessons() {
        return this.get('lessons');
    }

    async getGlossary() {
        return this.get('glossary');
    }

    async validateMoves(hand, leftEnd, rightEnd) {
        return this.post('validate-moves', {
            hand,
            left_end: leftEnd,
            right_end: rightEnd,
        });
    }
}

class ApiError extends Error {
    constructor(message, status, payload) {
        super(message);
        this.name = 'ApiError';
        this.status = status;
        this.payload = payload;
    }
}

const api = new ApiClient(API_BASE);

export { api, ApiClient, ApiError };
