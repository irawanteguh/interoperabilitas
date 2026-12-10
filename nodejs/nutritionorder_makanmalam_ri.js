'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'nutritionorder_makanmalam_ri',
    controller: 'PostNutritionOrder',
    action    : 'makanmalam_ri',
    intervalMs: 60_000,
});
