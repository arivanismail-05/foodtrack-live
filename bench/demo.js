// Live demo helper.
//   node bench/demo.js counter   -> same request 3 times on both servers
//   node bench/demo.js leak      -> Aram adds food, Sara sees it (broken)
//   node bench/demo.js fixed     -> Aram adds food, Sara sees nothing (fixed)
const NORMAL = 'http://localhost:8000/api';
const OCTANE = 'http://localhost:8001/api';

async function call(method, url, body) {
    const res = await fetch(url, {
        method,
        headers: { 'Content-Type': 'application/json', Accept: 'application/json' },
        body: body ? JSON.stringify(body) : undefined,
    });

    return JSON.stringify(await res.json());
}

const demo = process.argv[2];

if (demo === 'counter') {
    for (const [name, base] of [['Normal Laravel', NORMAL], ['Octane', OCTANE]]) {
        console.log(`\n${name}:`);
        for (let i = 1; i <= 3; i++) {
            console.log(`  request ${i} -> ${await call('GET', `${base}/counter`)}`);
        }
    }
}

if (demo === 'leak') {
    console.log('Aram adds Kebab   ->', await call('POST', `${OCTANE}/leaky-cart`, { user: 'aram', item: 'Kebab' }));
    console.log("Sara opens her cart ->", await call('GET', `${OCTANE}/leaky-cart?user=sara`), "  ❌ Sara sees Aram's food!");
}

if (demo === 'fixed') {
    console.log('Aram adds Kebab   ->', await call('POST', `${OCTANE}/cart`, { user: 'aram', item: 'Kebab' }));
    console.log("Sara opens her cart ->", await call('GET', `${OCTANE}/cart?user=sara`), '  ✅ empty, as it should be');
    console.log("Aram opens his cart ->", await call('GET', `${OCTANE}/cart?user=aram`));
}
