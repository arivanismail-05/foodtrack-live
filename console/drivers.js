// Join the presence channel and see who is online.
//   node console/drivers.js karwan
//   node console/drivers.js kitchen     (the restaurant can watch too)
import { connect, login } from './echo.js';

const name = process.argv[2] ?? 'karwan';

const { token, user } = await login(name);
const echo = connect(token);

console.log(`🛵 ${user.name} joined the drivers channel`);

echo.join('drivers')
    .here((users) => {
        console.log(`🟢 Online now: ${users.map((u) => u.name).join(', ')}`);
    })
    .joining((u) => {
        console.log(`➕ ${u.name} is online`);
    })
    .leaving((u) => {
        console.log(`➖ ${u.name} went offline`);
    })
    .error(() => {
        console.log(`⛔ ${user.name} is not allowed in the drivers channel`);
    });
