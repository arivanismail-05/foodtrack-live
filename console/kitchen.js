// The restaurant sends commands to the API. Laravel then broadcasts the event.
//   node console/kitchen.js status 1 cooking      (placed, cooking, on_the_way, delivered)
//   node console/kitchen.js sold-out 4
import { api, login } from './echo.js';

const [command, id, status] = process.argv.slice(2);

const { token } = await login('kitchen');

let result;

if (command === 'status') {
    result = await api(token, 'PATCH', `/orders/${id}/status`, { status });
} else if (command === 'sold-out') {
    result = await api(token, 'PATCH', `/menu/${id}/sold-out`);
} else {
    console.log('Usage: node console/kitchen.js status <order> <status>  |  sold-out <menu item>');
    process.exit(1);
}

if (result.status === 200) {
    console.log(`🍳 Done: ${command} ${id} ${status ?? ''}`);
} else {
    console.log(`❌ ${result.status}: ${result.data.message}`);
}
