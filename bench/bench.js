// Simple benchmark: send many requests and measure the speed.
//   node bench/bench.js http://localhost:8000/api/menu 300 10
//   (url, total requests, requests at the same time)
const [url, total = 300, concurrency = 10] = process.argv.slice(2);

let sent = 0;
const times = [];

async function worker() {
    while (sent < total) {
        sent++;
        const start = performance.now();
        await fetch(url).then((res) => res.text());
        times.push(performance.now() - start);
    }
}

const start = performance.now();
await Promise.all(Array.from({ length: concurrency }, worker));
const seconds = (performance.now() - start) / 1000;

const average = times.reduce((a, b) => a + b, 0) / times.length;

console.log(`URL:               ${url}`);
console.log(`Requests:          ${times.length}`);
console.log(`Total time:        ${seconds.toFixed(2)} s`);
console.log(`Requests / second: ${(times.length / seconds).toFixed(1)}`);
console.log(`Average response:  ${average.toFixed(1)} ms`);
