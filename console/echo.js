// Shared helper for the console clients: login, call the API, connect to Reverb.
// Run every script from the project folder, for example: node console/customer.js aram
import Echo from 'laravel-echo';
import Pusher from 'pusher-js';

process.loadEnvFile('.env');

const API = 'http://localhost:8000/api';

// Log in with the demo password and get a Sanctum token.
export async function login(name) {
    const res = await fetch(`${API}/login`, {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: JSON.stringify({ email: `${name}@foodtrack.test`, password: 'password' }),
    });

    if (!res.ok) {
        throw new Error(`Login failed for "${name}"`);
    }

    return res.json(); // { token, user }
}

// Call our Laravel API with the token.
export async function api(token, method, path, body) {
    const res = await fetch(`${API}${path}`, {
        method,
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            Authorization: `Bearer ${token}`,
        },
        body: body ? JSON.stringify(body) : undefined,
    });

    return { status: res.status, data: await res.json() };
}

// Open a WebSocket connection to Reverb.
// The token is sent to /api/broadcasting/auth when we join a private or presence channel.
export function connect(token) {
    const echo = new Echo({
        broadcaster: 'reverb',
        Pusher,
        key: process.env.REVERB_APP_KEY,
        wsHost: process.env.REVERB_HOST,
        wsPort: Number(process.env.REVERB_PORT), // 8096
        forceTLS: false,
        enabledTransports: ['ws'],
        authEndpoint: `${API}/broadcasting/auth`,
        auth: {
            headers: { Authorization: `Bearer ${token}`, Accept: 'application/json' },
        },
    });

    echo.connector.pusher.connection.bind('connected', () => {
        console.log(`✅ Connected to Reverb on ws://${process.env.REVERB_HOST}:${process.env.REVERB_PORT}`);
    });

    return echo;
}
