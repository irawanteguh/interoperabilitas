'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'nutritionorderri',
    controller: 'PostNutritionOrder',
    action    : 'makanpagi_ri',
    intervalMs: 60_000,
});
