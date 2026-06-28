/** Configurations */

Msst.window.CreateConf = function (config) {
    config = config || {};

    Ext.applyIf(config, {
            title: _('msst_title_conf_add'),
            action: 'mgr/confs/create',
        }
    );
    Msst.window.CreateConf.superclass.constructor.call(this, config);
};
Ext.extend(Msst.window.CreateConf, Msst.window.Default, {
    getFields: function (config) {
        return [{
            layout: 'form',
            anchor: '100%',
            items: [{
                xtype: 'hidden',
                name: 'id',
            }, {
                xtype: 'textfield',
                fieldLabel: _('msst_name'),
                name: 'name',
                anchor: '100%'
            }, {
                xtype: 'textarea',
                fieldLabel: _('msst_desc'),
                name: 'desc',
                anchor: '100%'
            }]
        }]
    }
});
Ext.reg('msst-window-createconf', Msst.window.CreateConf);