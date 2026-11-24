// A customer waits for live updates.
//   node console/customer.js aram       -> listen to Aram's own orders
//   node console/customer.js sara 1     -> Sara tries to listen to order 1 (Aram's) -> refused
import { api, connect, login } from './echo.js';

const name = process.argv[2] ?? 'aram';
const spyOrderId = process.argv[3];

const { token, user } = await login(name);
const echo = connect(token);

console.log(`👤 ${user.name} is waiting for updates...`);

// Private channel: one per order. Reverb asks Laravel first: "Is this user allowed?"
const { data: orders } = await api(token, 'GET', '/orders');
const orderIds = spyOrderId ? [spyOrderId] : orders.map((order) => order.id);

for (const id of orderIds) {
    echo.private(`orders.${id}`)
        .listen('OrderStatusUpdated', (e) => {
            console.log(`📦 Order #${e.order_id} (${e.item}) is now: ${e.status}`);
        })
        .error(() => {
            console.log(`⛔ Not allowed to listen to order #${id}`);
        });
}

// Public channel: everyone gets it.
echo.channel('menu').listen('MenuItemSoldOut', (e) => {
    console.log(`📢 ${e.item} is sold out`);
});
