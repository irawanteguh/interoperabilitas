'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'clinicalimpressionrj',
    controller: 'PostClinicalImpression',
    action    : 'ClinicalImpressionRJ',
    intervalMs: 60_000,
});
