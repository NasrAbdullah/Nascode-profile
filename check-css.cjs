const fs = require("fs");
const path = require("path");
const postcss = require("postcss");

function scan(folder) {
    for (const item of fs.readdirSync(folder, { withFileTypes: true })) {
        const full = path.join(folder, item.name);

        if (item.isDirectory()) {
            scan(full);
            continue;
        }

        if (!item.name.endsWith(".css")) continue;

        try {
            postcss.parse(fs.readFileSync(full, "utf8"), { from: full });
            console.log("OK: " + full);
        } catch (error) {
            console.log("\nCSS ERROR: " + full);
            console.log("Line: " + error.line + ", Column: " + error.column);
            console.log(error.reason);
        }
    }
}

scan("resources/css");