const { registerBlockType } = wp.blocks;
const { createElement: el } = wp.element;

registerBlockType('post-pdf-download/button', {
    apiVersion: 2,
    title: 'Download PDF Button',
    icon: 'download',
    category: 'widgets',
    edit: function () {
        return el('div', { className: 'post-pdf-download-block-preview' }, 'Download PDF (preview)');
    },
    save: function () {
        return null; // server-side render
    }
});
