/** Confs Grids */

Msst.grid.Confs = function (config) {
    config = config || {};
    Ext.apply(config, {

        url: Msst.config.connector_url,
        baseParams: {
            action: 'mgr/confs/getlist'
        },
    });
    Msst.grid.Confs.superclass.constructor.call(this, config);
};
Ext.extend(Msst.grid.Confs, Msst.grid.Default, {

    getFields: function () {
        return [
            'id',
            'name',
            'desc',
            'actions'
        ];
    },

    getColumns: function () {
        return [
            {dataIndex: 'id', width: 40, header: _('msst_id')},
            {dataIndex: 'name', width: 330, header: _('msst_name')},
            {dataIndex: 'desc', width: 330, header: _('msst_desc')},
            {header: '', dataIndex: 'actions', width: 100, renderer: Msst.utils.renderActions, id: 'actions'}
        ]
    },

    createItem: function (btn, e) {

        if (this.windows.createConf) {
            this.windows.createConf.close();
            this.windows.createConf.destroy();
        }

        this.windows.createConf = MODx.load({
            xtype: 'msst-window-createconf',
            listeners: {
                'success': {
                    fn: function () {
                        this.refresh();
                    }, scope: this
                }
            }
        });

        this.windows.createConf.fp.getForm().reset();
        this.windows.createConf.show(e.target);
    },
    updateItem: function (grid, e, row) {
        if (typeof (row) != 'undefined') {
            this.menu.record = row.data;
        }
        var id = this.menu.record.id;

        MODx.loadPage('mgr/confs', 'namespace=msschematools&id=' + id);
    },
    removeItem: function (grid, e) {
        var ids = this._getSelectedIds();
        if (!ids) {
            return;
        }

        MODx.msg.confirm({
            title: _('msst_msg_remove'),
            text: _('msst_msg_remove_desc'),
            url: this.config.url,
            params: {
                action: 'mgr/confs/remove',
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

Ext.reg('msst-grid-confs', Msst.grid.Confs);