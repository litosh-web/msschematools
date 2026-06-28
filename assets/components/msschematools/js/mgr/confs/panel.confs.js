Msst.page.Confs = function (config) {
    config = config || {};
    Ext.applyIf(config, {
        formpanel: 'msst-panel-confs',
        components: [{
            xtype: 'msst-panel-confs'
        }],
        buttons: this.getButtons(),
    });
    Msst.page.Confs.superclass.constructor.call(this, config);
};
Ext.extend(Msst.page.Confs, MODx.Component, {
    getButtons: function () {
        return [{
            text: _('save')
            , cls: 'primary-button'
            , method: 'remote'
            , process: 'mgr/confs/update'
            , keys: [{
                key: MODx.config.keymap_save || 's'
                , ctrl: true
            }]
        }, {
            text: _('cancel')
            , params: {a: 'mgr/home', namespace: 'msschematools'}
        }];

    },
});
Ext.reg('msst-page-confs', Msst.page.Confs);