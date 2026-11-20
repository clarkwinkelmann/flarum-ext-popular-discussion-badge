import app from 'flarum/admin/app';
import Extend from 'flarum/common/extenders';
import CustomExtensionPage from './components/CustomExtensionPage';

const translationPrefix = 'clarkwinkelmann-popular-discussion-badge.admin.settings.';

export default [
    new Extend.Admin()
        .page(CustomExtensionPage)
        .generalIndexItems('settings', () => [
            {
                id: 'mode',
                label: app.translator.trans(translationPrefix + 'mode') as string,
            },
            {
                id: 'scheduler_frequency',
                label: app.translator.trans(translationPrefix + 'scheduler_frequency') as string,
            },
            {
                id: 'conditions',
                label: app.translator.trans(translationPrefix + 'conditions') as string,
            },
        ]),
];
