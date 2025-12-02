(function (blocks, element, blockEditor) {
  var el = element.createElement;

  var blockDefs = [
    { name: 'hero', title: 'DSI Hero', description: 'Hero section with headline and email opt-in.' },
    { name: 'authority', title: 'DSI Authority Strip', description: 'Trusted by / authority bar.' },
    { name: 'pathways', title: 'DSI Pathways', description: 'Choose your path section for new vs existing visitors.' },
    { name: 'events', title: 'DSI Events', description: 'Upcoming seminars and events grid.' },
    { name: 'courses', title: 'DSI Courses', description: 'Online courses grid.' },
    { name: 'products', title: 'DSI Products', description: 'Store / products section.' },
    { name: 'membership', title: 'DSI Membership & Instructor', description: 'Membership and instructor path split section.' },
    { name: 'testimonials', title: 'DSI Testimonials', description: 'Testimonials / social proof.' },
    { name: 'final-cta-footer', title: 'DSI Final CTA & Footer', description: 'Final email opt-in + footer links.' }
  ];

  blockDefs.forEach(function (def) {
    blocks.registerBlockType('dsi/' + def.name, {
      title: def.title,
      icon: 'shield',
      category: 'layout',
      supports: { html: false },

      edit: function () {
        return el(
          'div',
          { className: 'dsi-block-placeholder' },
          el('strong', null, def.title),
          el('p', null, def.description),
          el('p', { className: 'dsi-block-note' }, 'Rendered on the front-end by the DSI Homepage Blocks plugin.')
        );
      },

      save: function () {
        return null;
      }
    });
  });
})(window.wp.blocks, window.wp.element, window.wp.blockEditor || window.wp.editor);
