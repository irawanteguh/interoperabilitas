'use strict';

module.exports = {
    apps: [
        {
            name: 'interoperabilitas-practitioner',
            cwd: __dirname,
            script: './practitioner.js',
            exec_mode: 'fork',
            instances: 1,
        },
        {
            name: 'interoperabilitas-patient',
            cwd: __dirname,
            script: './patient.js',
            exec_mode: 'fork',
            instances: 1,
        },
        {
            name: 'interoperabilitas-observation-rj-ttv-nadi',
            cwd: __dirname,
            script: './observation_rj_ttv_nadi.js',
            exec_mode: 'fork',
            instances: 1,
        },
        {
            name: 'interoperabilitas-observation-rj-ttv-pernapasan',
            cwd: __dirname,
            script: './observation_rj_ttv_pernapasan.js',
            exec_mode: 'fork',
            instances: 1,
        },
        {
            name: 'interoperabilitas-observation-rj-ttv-sistol',
            cwd: __dirname,
            script: './observation_rj_ttv_sistol.js',
            exec_mode: 'fork',
            instances: 1,
        },
        {
            name: 'interoperabilitas-observation-rj-ttv-diastol',
            cwd: __dirname,
            script: './observation_rj_ttv_diastol.js',
            exec_mode: 'fork',
            instances: 1,
        },
        {
            name: 'interoperabilitas-observation-rj-ttv-suhu',
            cwd: __dirname,
            script: './observation_rj_ttv_suhu.js',
            exec_mode: 'fork',
            instances: 1,
        },
        {
            name: 'interoperabilitas-encounter-igd',
            cwd: __dirname,
            script: './encounter_igd.js',
            exec_mode: 'fork',
            instances: 1,
        },
        {
            name: 'interoperabilitas-encounter-ri',
            cwd: __dirname,
            script: './encounter_ri.js',
            exec_mode: 'fork',
            instances: 1,
        },
        {
            name: 'interoperabilitas-encounter-rj',
            cwd: __dirname,
            script: './encounter_rj.js',
            exec_mode: 'fork',
            instances: 1,
        },
    ],
};
