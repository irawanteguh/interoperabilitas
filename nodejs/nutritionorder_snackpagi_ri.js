'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'nutritionorder_snackpagi_ri',
    controller: 'PostNutritionOrder',
    action    : 'snackpagi_ri',
    intervalMs: 60_000,
});
