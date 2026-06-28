Msst.panel.Confs = function (config) {
    config = config || {};
    Ext.apply(config, {
        id: 'msst-panel-confs',
        url: Msst.config.connector_url,
        border: false,
        cls: 'container',
        baseParams: {
            action: 'mgr/confs/update'
        },
        items: this.getItems(config),
        listeners: this.getListeners(config)
    });
    Msst.panel.Confs.superclass.constructor.call(this, config);
};
Ext.extend(Msst.panel.Confs, MODx.FormPanel, {

    getListeners: function (config) {
        return {
            'setup': {
                fn: this.setup,
                scope: this
            }
        };
    },

    setup: function () {
        MODx.Ajax.request({
            url: Msst.config.connector_url
            , params: {
                action: 'mgr/confs/get'
                , id: MODx.request.id
            },
            listeners: {
                'success': {
                    fn: function (r) {
                        //console.log(r.object);
                        this.getForm().setValues(r.object);
                        Ext.getCmp('msst-grid-items').getStore().load();
                    },
                    scope: this
                }
            }
        });
    },

    getItems: function (config) {

        return [{
            html: '<h2>' + _('msst') + '</h2>',
            border: false,
        }, {
            layout: 'form',
            labelAlign: 'top',
            cls: 'main-wrapper ',
            items: [{
                layout: 'column',
                items: [{
                    columnWidth: .7,
                    layout: 'form',
                    items: [{
                        fieldLabel: _('msst_name'),
                        name: 'name',
                        xtype: 'textfield',
                        anchor: '100%',
                    }]
                }, {
                    columnWidth: .3,
                    layout: 'form',
                    items: [{
                        fieldLabel: _('msst_grid_type'),
                        name: 'schema',
                        id: 'msst-combo-type',
                        xtype: 'msst-combo-local',
                        tpl: new Ext.XTemplate('<tpl for="."><div class="x-combo-list-item"><span style="font-weight: bold">{name:htmlEncode}</span> - <span style="font-style: italic">{value:htmlEncode}</span>'
                            , '<br />{description:htmlEncode}</div></tpl>'),
                        store: new Ext.data.ArrayStore({
                            fields: ['value', 'name', 'description'],
                            data: [
                                ["organization", _('organization'), _('organization_desc')],
                                ["product", _('product'), _('product_desc')],
                                ["article", _('article'), _('article_desc')],
                                ["breadcrumblist", _('breadcrumblist'), _('breadcrumblist_desc')],
                            ],
                        }),
                        listeners: {
                            select: this.changeTemplate
                        }
                    }],
                }]
            }, {
                layout: 'form',
                items: [{
                    name: 'id',
                    xtype: 'hidden'
                }, {
                    fieldLabel: _('msst_desc'),
                    name: 'desc',
                    xtype: 'textarea',
                    anchor: '100%',
                }]
            }]
        }, {
            xtype: 'msst-grid-items',
            id: 'msst-grid-items',
            cls: 'main-wrapper ',
        }];
    },

    changeTemplate: function (c) {
        //console.log(c.getValue());
        Ext.getCmp('msst-grid-items').getStore().load();
    },
});
Ext.reg('msst-panel-confs', Msst.panel.Confs);