/** Default Grid **/

Msst.grid.Default = function (config) {
    config = config || {};

    Ext.applyIf(config, {
        url: Msst.config.connector_url,
        baseParams: {},
        autoHeight: true,
        paging: true,
        remoteSort: true,
        fields: this.getFields(config),
        columns: this.getColumns(config),
        listeners: this.getListeners(config),
        viewConfig: {
            forceFit: true,
            enableRowBody: true,
            autoFill: true,
            showPreview: true,
            scrollOffset: -10,
        },
        tbar: [{
            text: '<i class="icon icon-plus"></i> ' + _('msst_add'),
            handler: this.createItem,
            scope: this
        }],
        pageSize: 5,
        enableDragDrop: false
    });
    Msst.grid.Default.superclass.constructor.call(this, config);

    if (config.enableDragDrop && config.ddAction) {
        this.on('render', function (grid) {
            grid._initDD(config);
        });
    }

    // Clear selection on grid refresh
    this.store.on('load', function () {
        if (this._getSelectedIds().length) {
            this.getSelectionModel().clearSelections();
        }
    }, this);

};
Ext.extend(Msst.grid.Default, MODx.grid.Grid, {

    onClick: function (e) {
        var elem = e.getTarget();
        if (elem.nodeName == 'BUTTON') {
            var row = this.getSelectionModel().getSelected();
            if (typeof (row) != 'undefined') {
                var type = elem.getAttribute('type');
                if (type == 'menu') {
                    var ri = this.getStore().find('id', row.id);
                    return this._showMenu(this, ri, e);
                } else {
                    this.menu.record = row.data;
                    return this[type](this, e);
                }
            }
        }
        return this.processEvent('click', e);
    },

    _getSelectedIds: function () {
        var ids = [];
        var selected = this.getSelectionModel().getSelections();

        for (var i in selected) {
            if (!selected.hasOwnProperty(i)) {
                continue;
            }
            ids.push(selected[i]['id']);
        }

        return ids;
    },

    getMenu: function (grid, rowIndex) {
        var menu = [{
            text: '<i class="icon icon-edit x-menu-item-icon"></i> ' + _('msst_update'),
            handler: this.updateItem,
            scope: this
        }, {
            text: '<i class="icon icon-trash x-menu-item-icon"></i> ' + _('msst_remove'),
            handler: this.removeItem,
            scope: this
        }];
        this.addContextMenuItem(menu);
    },

    getListeners: function () {
        return {
            rowDblClick: function (grid, rowIndex, e) {
                var row = grid.store.getAt(rowIndex);
                this.updateItem(grid, e, row);
            }
        };
    },

    getColumns: function (config) {
        return ['id'];
    },
    getFields: function () {
        return [];
    },

    _initDD: function (config) {
        var grid = this;
        var el = grid.getEl();

        new Ext.dd.DropTarget(el, {
            ddGroup: grid.ddGroup,
            notifyDrop: function (dd, e, data) {
                var store = grid.getStore();
                var target = store.getAt(dd.getDragData(e).rowIndex);
                var sources = [];
                if (data.selections.length < 1 || data.selections[0].id == target.id) {
                    return false;
                }
                for (var i in data.selections) {
                    if (!data.selections.hasOwnProperty(i)) {
                        continue;
                    }
                    var row = data.selections[i];
                    sources.push(row.id);
                }

                el.mask(_('loading'), 'x-mask-loading');
                MODx.Ajax.request({
                    url: config.url,
                    params: {
                        action: config.ddAction,
                        sources: Ext.util.JSON.encode(sources),
                        target: target.id,
                    },
                    listeners: {
                        success: {
                            fn: function () {
                                el.unmask();
                                grid.refresh();
                                if (typeof (grid.reloadTree) == 'function') {
                                    sources.push(target.id);
                                    grid.reloadTree(sources);
                                }
                            }, scope: grid
                        },
                        failure: {
                            fn: function () {
                                el.unmask();
                            }, scope: grid
                        },
                    }
                });
            },
            notifyOver: function (dragSource, e, data) {
                if (dragSource.getDragData(e)) {
                    var targetNode = dragSource.getDragData(e).selections[0];
                    var sourceNode = data.selections[0];

                    //console.log(sourceNode);

                    if (sourceNode.data['id'] == targetNode.data['id']) {
                        return this.dropNotAllowed;
                    }
                    return this.dropAllowed;
                }
                return this.dropNotAllowed;
            },
        });
    },

});
Ext.reg('msst-grid-default', Msst.grid.Default);