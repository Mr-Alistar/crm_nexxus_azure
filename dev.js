import concurrently from 'concurrently';
import chalk from 'chalk';
import os from 'os';

/* ─────────────────────────────
   🎨 PALETA DE COLORES
───────────────────────────── */
const brand   = chalk.hex('#37ddc4');
const info    = chalk.hex('#4fc3f7');
const success = chalk.hex('#43a047');
const warning = chalk.hex('#fbc02d');
const error   = chalk.hex('#e53935');
const muted   = chalk.gray;
const bold    = chalk.bold;

/* ─────────────────────────────
   ⚙️ CONFIGURACIÓN LOCAL
───────────────────────────── */
const host = '127.0.0.1';
const isWindows = os.platform() === 'win32';
const shell = isWindows ? 'powershell -Command' : 'sh -c';

/* ─────────────────────────────
   🧱 BANNER
───────────────────────────── */
const banner = `
 /$$   /$$ /$$$$$$$$ /$$   /$$ /$$   /$$ /$$   /$$  /$$$$$$ 
| $$$ | $$| $$_____/| $$  / $$| $$  / $$| $$  | $$ /$$__  $$
| $$$$| $$| $$      |  $$/ $$/|  $$/ $$/| $$  | $$| $$  \\__/
| $$ $$ $$| $$$$$    \\  $$$$/  \\  $$$$/ | $$  | $$|  $$$$$$ 
| $$  $$$$| $$__/     >$$  $$   >$$  $$ | $$  | $$ \____  $$
| $$\\  $$$| $$       /$$/\\  $$ /$$/\\  $$| $$  | $$ /$$  \\ $$
| $$ \\  $$| $$$$$$$$| $$  \\ $$| $$  \\ $$|  $$$$$$/|  $$$$$$/
|__/  \\__/|________/|__/  |__/|__/  |__/ \\______/    \\______/
`;

const viteWaiting = chalk.cyan(' Esperando compilación inicial...');
const phpStarting = chalk.white(` Iniciando servidor en http://${host}:8000 ...`);

/* ─────────────────────────────
   🧼 LIMPIEZA + HEADER
───────────────────────────── */
console.clear();
console.log(brand(banner));
console.log(muted('━'.repeat(70)));
console.log(
  `${brand('●')} ${bold('SISTEMA CRM')} ${muted('·')} ` +
  `${info('Modo desarrollo')} ${muted('·')} ` +
  `${warning(`Acceso local: http://${host}:8000`)}`
);
console.log(muted('━'.repeat(70)) + '\n');

/* ─────────────────────────────
   🚀 CONFIGURACIÓN DE COMANDOS
───────────────────────────── */
// Servidor de desarrollo Vite estándar (localhost)
const viteCommand = `${shell} "echo '${viteWaiting}'; npm run dev"`;

const phpCommand = isWindows
  ? `${shell} "Start-Sleep -s 3; echo ''; echo '${phpStarting}'; php artisan serve --host=${host}"`
  : `${shell} "sleep 3; echo ''; echo '${phpStarting}'; php artisan serve --host=${host}"`;

/* ─────────────────────────────
   🚀 PROCESOS
───────────────────────────── */
const { result } = concurrently(
  [
    { command: viteCommand, name: 'VITE', prefixColor: 'cyan' },
    { command: phpCommand, name: 'SERV', prefixColor: 'green' },
  ],
  {
    prefix: brand('▊ ') + bold('{name}') + muted(' »'),
    killOthersOn: ['success', 'failure'],
    handleInput: false,
  }
);

/* ─────────────────────────────
   🛑 CTRL + C (ELEGANTE)
───────────────────────────── */
process.on('SIGINT', () => {
  console.log('\n' + muted('─'.repeat(70)));
  console.log(`${success('✔')} ${bold(' Servicios detenidos')} ${muted('·')} ${info('Cierre manual correcto')}`);
  console.log(muted('─'.repeat(70)));
  process.exit(0);
});

/* ─────────────────────────────
   🧾 RESULTADO FINAL
───────────────────────────── */
result.then(
  () => { console.log(`\n${success('✔')} ${bold('Finalizado')}: Los servicios se detuvieron correctamente.`); },
  () => { console.log(`\n${error('✘')} ${bold('Error')}: Se detectó un fallo en los procesos.`); }
);