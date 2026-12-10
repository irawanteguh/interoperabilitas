'use strict';

const { startService } = require('./lib/service');

startService({
    endpoint  : 'nutritionorder_makansiang_ri',
    controller: 'PostNutritionOrder',
    action    : 'makansiang_ri',
    intervalMs: 60_000,
});
