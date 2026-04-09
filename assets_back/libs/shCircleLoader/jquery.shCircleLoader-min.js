/*!
 * shCircleLoader - jQuery Circle Loading Animation
 * Version: 1.0.0
 */
(function($) {
  $.fn.shCircleLoader = function(options) {
    var settings = $.extend({
      radius: "auto",
      dotsRadius: "auto",
      color: "auto",
      dots: 12,
      duration: 1,
      clockwise: true,
      externalCss: false,
      keyframes: '0%{{prefix}transform:scale(1)}80%{{prefix}transform:scale(.3)}100%{{prefix}transform:scale(1)}'
    }, options);
    
    return this.each(function() {
      var $container = $(this);
      var containerWidth = $container.width() || 50;
      var containerHeight = $container.height() || 50;
      
      // Calculate radius
      var radius = settings.radius === "auto" ? 
        Math.min(containerWidth, containerHeight) / 3 : 
        parseInt(settings.radius);
      
      // Calculate dot radius
      var dotsRadius = settings.dotsRadius === "auto" ? 
        radius / 6 : 
        parseInt(settings.dotsRadius);
      
      // Get color
      var color = settings.color === "auto" ? 
        $container.css('color') || '#3b82f6' : 
        settings.color;
      
      // Clear container
      $container.empty();
      
      // Apply container styles if not using external CSS
      if (!settings.externalCss) {
        $container.css({
          'position': 'relative',
          'width': radius * 2.5 + 'px',
          'height': radius * 2.5 + 'px',
          'margin': '0 auto'
        });
      }
      
      // Create dots
      var angleStep = 360 / settings.dots;
      var direction = settings.clockwise ? 1 : -1;
      
      // Generate animation keyframes
      var animationName = 'shCircleLoader_' + Math.random().toString(36).substr(2, 9);
      var keyframesCSS = settings.keyframes
        .replace(/\{prefix\}/g, '-webkit-')
        .replace(/\{prefix\}/g, '');
      
      // Create style element for keyframes
      var styleSheet = $('<style>').text(
        '@-webkit-keyframes ' + animationName + '{' + keyframesCSS + '}' +
        '@keyframes ' + animationName + '{' + keyframesCSS + '}'
      );
      $('head').append(styleSheet);
      
      for (var i = 0; i < settings.dots; i++) {
        var angle = (angleStep * i * direction) * (Math.PI / 180);
        var x = radius * Math.cos(angle) + radius;
        var y = radius * Math.sin(angle) + radius;
        
        var $dot = $('<div>').css({
          'position': 'absolute',
          'width': dotsRadius * 2 + 'px',
          'height': dotsRadius * 2 + 'px',
          'background-color': color,
          'border-radius': '50%',
          'left': x + 'px',
          'top': y + 'px',
          'transform': 'translate(-50%, -50%)',
          'animation': animationName + ' ' + settings.duration + 's ease-in-out infinite',
          'animation-delay': (i * settings.duration / settings.dots) + 's',
          'opacity': 1 - (i / settings.dots * 0.7)
        });
        
        $container.append($dot);
      }
    });
  };
})(jQuery);
