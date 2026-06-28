Msst.page.Home = function (config) {
    config = config || {};
    Ext.applyIf(config, {
        components: [{
            xtype: 'msst-panel-home'
        }]
    });
    Msst.page.Home.superclass.constructor.call(this, config);
};
Ext.extend(Msst.page.Home, MODx.Component);
Ext.reg('msst-page-home', Msst.page.Home);