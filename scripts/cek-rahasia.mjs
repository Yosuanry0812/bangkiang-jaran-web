// Memindai berkas yang dilacak git untuk rahasia yang tidak boleh ikut di-push.
// Hanya nama berkas dan jenis temuan yang dicetak, nilainya tidak pernah ditampilkan.
import { execFileSync } from 'node:child_process';
import { readFileSync, statSync } from 'node:fs';

const patterns = {
    'kunci SMTP/API Brevo': /x(smtpsib|keysib)-[a-f0-9]{32,}/i,
    'APP_KEY Laravel': /APP_KEY=base64:[A-Za-z0-9+/]{40,}=*/,
    'password di berkas env': /^[ \t]*(DB_PASSWORD|MAIL_PASSWORD|SNAPSHOT_USER_PASSWORD|SEED_ADMIN_PASSWORD)=(?!\s*$|null\b|"")\S{6,}/m,
    'token GitHub': /gh[pousr]_[A-Za-z0-9]{36,}/,
    'private key': /-----BEGIN (RSA |EC |OPENSSH )?PRIVATE KEY-----/,
};

const files = execFileSync('git', ['ls-files', '-z'], { encoding: 'utf8' }).split('\0').filter(Boolean);
const findings = [];

for (const file of files) {
    if (/(^|\/)\.env($|\.)/.test(file) && !file.endsWith('.env.example')) {
        findings.push(`${file}: berkas env terlacak git`);
        continue;
    }
    try {
        if (statSync(file).size > 1_000_000) continue;
        const content = readFileSync(file, 'utf8');
        for (const [name, pattern] of Object.entries(patterns)) {
            if (pattern.test(content)) findings.push(`${file}: ${name}`);
        }
    } catch {
        // berkas sudah dihapus di working tree
    }
}

if (findings.length) {
    console.error('Push dibatalkan, kemungkinan ada rahasia:\n- ' + findings.join('\n- '));
    process.exit(1);
}
console.log(`cek rahasia: ${files.length} berkas, tidak ada temuan`);
