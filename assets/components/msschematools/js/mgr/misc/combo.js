/** Local Combo */

Msst.combo.Local = function (config) {

    config = config || {};
    Ext.applyIf(config, {
        fieldLabel: _('msst_combo_default'),
        hiddenName: config.name || 'combo_name',
        displayField: 'name',
        valueField: 'value',
        anchor: '100%',
        mode: 'local',
        editable: true,
        allowBlank: true,
    });
    Msst.combo.Local.superclass.constructor.call(this, config);
};
Ext.extend(Msst.combo.Local, MODx.combo.ComboBox);
Ext.reg('msst-combo-local', Msst.combo.Local);

/** Remote Combo */

Msst.combo.Remote = function (config) {

    config = config || {};
    Ext.applyIf(config, {
        name: 'conf'
        , hiddenName: 'conf'
        , url: Msst.config.connector_url
        , displayField: 'name'
        , valueField: 'id'
        , editable: true
        , value: 0
        , typeAhead: true
        , pageSize: 5
        , anchor: '100%'
    });
    Msst.combo.Remote.superclass.constructor.call(this, config);

};
Ext.extend(Msst.combo.Remote, MODx.combo.ComboBox);
Ext.reg('msst-combo-remote', Msst.combo.Remote);

Msst.combo.Schemas = function (config) {

    config = config || {};
    Ext.applyIf(config, {
        //id: 'msst-combo-schemas',
        baseParams: {
            action: 'mgr/confs/items/getschemas',
        },
    });
    Msst.combo.Schemas.superclass.constructor.call(this, config);

    this.store.on('beforeload', function (c) {
        var s = Ext.getCmp('msst-combo-type');
        var sv = s.getValue();

        c.baseParams.schema = sv;
    });

    this.store.on('load', function (t, r, o) {

        var c = this,
            id = c.getValue(),
            e = t.getById(id);

        c.extraBlockVisible(c, e);

        this.fireEvent('afterload', c);

    }, this);

};
Ext.extend(Msst.combo.Schemas, Msst.combo.Remote, {

    extraBlockVisible: function (t, e) {
        var b = Ext.getCmp('extrablock');
        b.removeAll();

        if (!e || !e.json.items) {
            return;
        }
        b.add(e.json.items);
        b.doLayout();
    }

});
Ext.reg('msst-combo-schemas', Msst.combo.Schemas);