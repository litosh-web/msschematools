/** Items */

Msst.grid.Items = function (config) {

    config = config || {};
    Ext.apply(config, {

        url: Msst.config.connector_url,
        baseParams: {
            action: 'mgr/confs/items/getlist',
            parent: MODx.request.id,
            limit: 5
        },
        listeners: this.getListeners(config)
    });
    Msst.grid.Items.superclass.constructor.call(this, config);

    this.store.on('beforeload', function (c) {
        var v = Ext.getCmp('msst-combo-type').getValue();
        c.baseParams.schema = v;
    });

};

Ext.extend(Msst.grid.Items, Msst.grid.Default, {

    _renderAuto: function (val, cell, row) {
        switch (val) {
            default:
                val = "<img src='"+ Msst.config.imagesUrl +"cancel.png' class='msst__status'>";
                break;
            case 1:
                val = "<img src='"+ Msst.config.imagesUrl +"success.png' class='msst__status'>";
                break;
            case 2:
                val = "<img src='"+ Msst.config.imagesUrl +"warning.png' class='msst__status'>";
                break;
        }
        return val;
    },

    _renderType: function (val, cell, row) {
        return _(val);
    },
    _renderKey: function (val, cell, row) {
        return val;
    },

    getFields: function () {
        return [
            'id',
            'type',
            'auto',
            'actions'
        ];
    },

    getColumns: function () {
        return [
            {dataIndex: 'id', width: 100, header: _('msst_id')},
            {dataIndex: 'type', width: 330, header: _('msst_type'), renderer: this._renderType},
            {dataIndex: 'type', width: 330, header: _('msst_key'), renderer: this._renderKey},
            {dataIndex: 'auto', width: 330, header: _('msst_auto'), renderer: this._renderAuto},
            {dataIndex: 'actions', width: 200, renderer: Msst.utils.renderActions, id: 'actions'}
        ]
    },

    createItem: function (btn, e) {

        if (this.windows.createItem) {
            this.windows.createItem.close();
            this.windows.createItem.destroy();
        }

        this.windows.createItem = MODx.load({
            xtype: 'msst-window-createitem',
            listeners: {
                'success': {
                    fn: function () {
                        this.refresh();
                    }, scope: this
                }
            }
        });

        this.windows.createItem.fp.getForm().reset();
        //this.windows.createItem.fp.getForm().setValues(r.object);
        this.windows.createItem.show(e.target);
    },
    updateItem: function (grid, e, row) {

        if (typeof (row) != 'undefined') {
            this.menu.record = row.data;
        }
        var id = this.menu.record.id;

        MODx.Ajax.request({
            url: Msst.config.connector_url,
            params: {
                action: 'mgr/confs/items/get',
                id: id
            },
            listeners: {
                success: {
                    fn: function (r) {

                        if (this.windows.updateItem) {
                            this.windows.updateItem.close();
                            this.windows.updateItem.destroy();
                        }

                        this.windows.updateItem = MODx.load({
                            xtype: 'msst-window-updateitem',
                            record: r,
                            listeners: {
                                success: {
                                    fn: function () {
                                        this.refresh();
                                    }, scope: this
                                },
                            }
                        });

                        this.windows.updateItem.fp.getForm().reset();
                        this.windows.updateItem.fp.getForm().setValues(r.object);
                        this.windows.updateItem.show(e.target);
                    }, scope: this
                },
            }
        });
    },
    removeItem: function (grid, e) {
        var ids = this._getSelectedIds();
        if (!ids) {
            return;
        }

        MODx.msg.confirm({
            title: _('msst_msg_remove'),
            text: _('msst_msg_remove_desc'),
            url: Msst.config.connector_url,
            params: {
                action: 'mgr/confs/items/remove',
                ids: ids.join(',')
            },
            listeners: {
                success: {
                    fn: function (r) {
                        this.refresh();
                    }, scope: this
                }
            }
        });
    },
});

Ext.reg('msst-grid-items', Msst.grid.Items);