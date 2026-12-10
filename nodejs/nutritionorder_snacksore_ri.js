'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'nutritionorder_snacksore_ri',
    controller: 'PostNutritionOrder',
    action    : 'snacksore_ri',
    intervalMs: 60_000,
});
