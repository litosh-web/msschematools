Msst.utils.renderActions = function (value, props, row) {

    var res = [];
    for (var i in row.data.actions) {
        if (!row.data.actions.hasOwnProperty(i)) {
            continue;
        }
        var a = row.data.actions[i];

        if (a['button']) {
            var cls = typeof (a['class']) == 'object' && a['class']['button']
                ? a['class']['button']
                : '';
            cls += ' icon icon-' + a['icon'];

            res.push(
                '<li>\
                    <button class="btn btn-default ' + cls + '" type="' + a['type'] + '" title="' + _('msst_action_' + a['type']) + '"></button>\
				</li>'
            );
        }
    }

    return '<ul class="msst-row-actions">' + res.join('') + '</ul>';
};