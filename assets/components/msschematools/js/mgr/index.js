var Msst = function (config) {
    config = config || {};

    Msst.superclass.constructor.call(this, config);
};
Ext.extend(Msst, Ext.Component, {
    page: {}, window: {}, grid: {}, tree: {}, panel: {}, combo: {}, config: {}, view: {}, utils: {}
});
Ext.reg('msst', Msst);

Msst = new Msst();