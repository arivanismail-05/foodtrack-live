// Live demo helper. Every step sends real HTTP requests to our Laravel API.
//   node bench/demo.js stats      -> same request 3 times on normal Laravel and on Octane
//   node bench/demo.js workers    -> 8 requests: which Octane worker answered each one
//   node bench/demo.js order      -> log in as Aram, place an order, list orders (on Octane)
//   node bench/demo.js leak       -> mistake 1: Sara sees Aram's cart
//   node bench/demo.js fixed      -> fix 1: one cart per user
//   node bench/demo.js greeting   -> mistake 2: the singleton keeps an old request
//   node bench/demo.js greeting-fixed -> fix 2
const NORMAL = 'http://localhost:8000/api';
const OCTANE = 'http://localhost:8001/api';

async function call(method, url, body, token) {
    const res = await fetch(url, {
        method,
        headers: {
            'Content-Type': 'application/json',
            Accept: 'application/json',
            ...(token ? { Authorization: `Bearer ${token}` } : {}),
        },
        body: body ? JSON.stringify(body) : undefined,
    });

    return res.json();
}

const show = (label, data) => console.log(`${label.padEnd(24)} -> ${JSON.stringify(data)}`);

const steps = {
    async stats() {
        for (const [name, base] of [['Normal Laravel', NORMAL], ['Octane', OCTANE]]) {
            console.log(`\n${name}:`);
            for (let i = 1; i <= 3; i++) {
                show(`  request ${i}`, await call('GET', `${base}/stats`));
            }
        }
    },

    async workers() {
        for (let i = 1; i <= 8; i++) {
            const { worker_id, requests_handled } = await call('GET', `${OCTANE}/stats`);
            show(`request ${i}`, { worker_id, requests_handled });
        }
    },

    async order() {
        const { token } = await call('POST', `${OCTANE}/login`, { email: 'aram@foodtrack.test', password: 'password' });
        show('Aram logs in', { token: token.slice(0, 12) + '...' });
        const order = await call('POST', `${OCTANE}/orders`, { menu_item_id: 1 }, token);
        show('Aram orders Kebab', { order: order.id, item: order.menu_item.name, status: order.status });
        const orders = await call('GET', `${OCTANE}/orders`, null, token);
        show("Aram's orders", orders.map((o) => o.menu_item.name));
    },

    async leak() {
        show('Aram adds Kebab', await call('POST', `${OCTANE}/leaky-cart`, { user: 'aram', item: 'Kebab' }));
        show('Sara opens her cart', await call('GET', `${OCTANE}/leaky-cart?user=sara`));
        console.log("❌ Sara sees Aram's food!");
    },

    async fixed() {
        show('Aram adds Kebab', await call('POST', `${OCTANE}/cart`, { user: 'aram', item: 'Kebab' }));
        show('Sara opens her cart', await call('GET', `${OCTANE}/cart?user=sara`));
        show('Aram opens his cart', await call('GET', `${OCTANE}/cart?user=aram`));
        console.log('✅ Each user has their own cart');
    },

    async greeting() {
        show('Aram asks', await call('GET', `${OCTANE}/greeting?name=Aram`));
        show('Sara asks', await call('GET', `${OCTANE}/greeting?name=Sara`));
        console.log('❌ The names are lost: the singleton kept the old request from boot time');
    },

    async 'greeting-fixed'() {
        show('Aram asks', await call('GET', `${OCTANE}/greeting-fixed?name=Aram`));
        show('Sara asks', await call('GET', `${OCTANE}/greeting-fixed?name=Sara`));
        console.log('✅ Each person gets their own name');
    },
};

const step = steps[process.argv[2]];

if (!step) {
    console.log(`Usage: node bench/demo.js <${Object.keys(steps).join(' | ')}>`);
    process.exit(1);
}

await step();
