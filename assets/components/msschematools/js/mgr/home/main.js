Msst.panel.Home = function (config) {
    config = config || {};
    Ext.apply(config, {
        border: false,
        baseCls: 'modx-formpanel',
        cls: 'container',
        layout: 'anchor',
        items: [{
            html: '<h2>' + _('msst') + '</h2>',
            border: false,
            cls: 'modx-page-header'
        }, {
            xtype: 'modx-tabs',
            defaults: {border: false, autoHeight: true},
            border: true,
            stateful: true,
            stateId: 'msst-panel-home',
            stateEvents: ['tabchange'],
            getState: function () {
                return {activeTab: this.items.indexOf(this.getActiveTab())};
            },
            hideMode: 'offsets',
            items: [{
                title: _('msst_confs'),
                layout: 'anchor',
                items: [{
                    html: _('msst_confs_desc'),
                    border: false,
                    bodyCssClass: 'panel-desc'
                }, {
                    xtype: 'msst-grid-confs',
                    cls: 'main-wrapper',
                    preventRender: true
                }]
            }]
        }]
    });
    Msst.panel.Home.superclass.constructor.call(this, config);
};
Ext.extend(Msst.panel.Home, MODx.Panel);
Ext.reg('msst-panel-home', Msst.panel.Home);