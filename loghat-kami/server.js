// The website now runs with ordinary PHP through XAMPP Apache.
const path = require('node:path');
const project = encodeURIComponent(path.basename(path.dirname(__dirname)));
console.log('Open http://localhost/' + project + '/loghat-kami/ in your browser. Start Apache and MySQL in XAMPP first.');
