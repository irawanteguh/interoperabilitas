'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'compositionresumerj',
    controller: 'PostComposition',
    action    : 'CompositionResumeRJ',
    intervalMs: 60_000,
});
