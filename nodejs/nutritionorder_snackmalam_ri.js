'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'nutritionorder_snackmalam_ri',
    controller: 'PostNutritionOrder',
    action    : 'snackmalam_ri',
    intervalMs: 60_000,
});
