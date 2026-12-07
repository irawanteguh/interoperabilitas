'use strict';

module.exports = {
    apps: [
        {
            name: 'interoperabilitas-encounter-igd',
            cwd: __dirname,
            script: './encounterigd.js',
            exec_mode: 'fork',
            instances: 1,
        },
        {
            name: 'interoperabilitas-encounter-rj',
            cwd: __dirname,
            script: './encounterrj.js',
            exec_mode: 'fork',
            instances: 1,
        },
    ],
};
