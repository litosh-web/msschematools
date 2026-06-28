/** Default Window **/

Msst.window.Default = function (config) {
    config = config || {};

    Ext.applyIf(config, {
            title: _('msst_title_calc_add'),
            autoHeight: true,
            width: 650,
            url: Msst.config.connector_url,
            action: 'mgr/create',
            fields: this.getFields(config),
            keys: this.getKeys(config),

        }
    );
    Msst.window.Default.superclass.constructor.call(this, config);
};
Ext.extend(Msst.window.Default, MODx.Window, {
    getFields: function () {
        return [{
            layout: 'form',
            anchor: '100%',
            items: [{
                xtype: 'textfield',
                fieldLabel: _('msst_name'),
                name: 'name',
                anchor: '100%'
            }]
        }]
    },
    getKeys: function () {
        return [{
            key: Ext.EventObject.ENTER,
            shift: true,
            fn: function () {
                this.submit();
            }, scope: this
        }];
    },
});
Ext.reg('msst-window-default', Msst.window.Default);