'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'questionnaireResponseMalnutrisiRJ',
    controller: 'PostQuestionnaireResponse',
    action    : 'QuestionnaireResponseMalnutrisiRJ',
    intervalMs: 60_000,
});
