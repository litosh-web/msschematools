/** Items */

Msst.window.CreateItem = function (config) {
    config = config || {};

    var schema = Ext.getCmp('msst-combo-type').getValue();

    Ext.applyIf(config, {
            //id: 'msst-window-item-create',
            title: _('msst_title_item_add'),
            baseParams: {
                action: 'mgr/confs/items/create',
                parent: MODx.request.id,
                schema: schema,
            },
        }
    );
    Msst.window.CreateItem.superclass.constructor.call(this, config);

    this.on('beforesubmit', function (v) {
        delete v.id;
        delete v.type;
        delete v.json;

        v = JSON.stringify(v);

        var j = this.fp.getForm().findField('json');
        j.setValue(v);

        console.log(v);
    });

};
Ext.extend(Msst.window.CreateItem, Msst.window.Default, {
    getFields: function (config) {
        return [{
            layout: 'form',
            anchor: '100%',
            items: [{
                xtype: 'hidden',
                name: 'id',
            }, {
                xtype: 'hidden',
                name: 'json',
            }, {
                xtype: 'msst-combo-schemas',
                fieldLabel: _('msst_type'),
                name: 'type',
                hiddenName: 'type',
                fields: ['id', 'name', 'description'],
                tpl: new Ext.XTemplate('<tpl for="."><div class="x-combo-list-item"><span style="font-weight: bold">{name:htmlEncode}</span> - <span style="font-style: italic">{id:htmlEncode}</span>'
                    , '<br />{description:htmlEncode}</div></tpl>'),
                listeners: {
                    afterload: function (c) {
                        var f = c.findParentByType('form').getForm();
                        var n = f.findField('json').getValue();

                        if (!n) {
                            return
                        }
                        n = JSON.parse(n);

                        //console.log(c.findParentByType('form').getForm());
                        f.setValues(n);
                    },
                    select: {
                        fn: function (c, e) {
                            this.extraBlockVisible(c, e);
                        }
                    },
                }
            }, {
                id: 'extrablock',
                layout: 'form',
            }]
        }]
    },
});
Ext.reg('msst-window-createitem', Msst.window.CreateItem);

Msst.window.UpdateItem = function (config) {
    config = config || {};
    this.ident = config.record.object.id;

    Ext.applyIf(config, {
        id: 'msst-window-item-update',
        title: _('msst_title_conf_update'),
        baseParams: {
            action: 'mgr/confs/items/update',
        },
    });

    Msst.window.UpdateItem.superclass.constructor.call(this, config);
};
Ext.extend(Msst.window.UpdateItem, Msst.window.CreateItem, {
    getFields: function (config) {
        return [{
            xtype: 'modx-tabs',
            items: [{
                title: _('msst_settings'),
                layout: 'form',
                items: Msst.window.CreateItem.prototype.getFields()
            }]
        }];
    }
});
Ext.reg('msst-window-updateitem', Msst.window.UpdateItem);