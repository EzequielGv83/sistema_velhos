(function($) {                                          // Compliant with jquery.noConflict()
$.fn.jCarouselLite = function(o) {
    o = $.extend({
        btnPrev: null,
        btnNext: null,
        btnFirst: null,
        btnLast: null,
        btnGo: null,
        btnPage: null,
        mouseWheel: false,
        auto: null,

        speed: 1000,
        easing: null,

        vertical: false,
        circular: false,
        visible: 4,
        start: 0,
        scroll: 4,
        
        global:false,
        pagina:false,

        beforeStart: null,
        afterEnd: null
    }, o || {});

    return this.each(function() {                           // Returns the element collection. Chainable.
        
        var running = false, animCss=o.vertical?"top":"left", sizeCss=o.vertical?"height":"width";
        var div = $(this), ul = $("ul", div), tLi = $("li", ul), tl = tLi.size(), v = o.visible;

        if(tl == 0) {
           return false;
        }
        if(o.circular) {
            ul.prepend(tLi.slice(tl-v-1+1).clone()).append(tLi.slice(0,v).clone());
            o.start += v;
        }

        var li = $("li", ul), itemLength = li.size(), curr = o.start;
        div.css("visibility", "visible");

        li.css({overflow: "hidden", float: o.vertical ? "none" : "left"});
        ul.css({margin: "0", padding: "0", position: "relative", "list-style-type": "none", "z-index": "1"});
        div.css({overflow: "hidden", position: "relative", "z-index": "2", left: "0px"});

        var liSize = o.vertical ? height(li) : width(li);   // Full li size(incl margin)-Used for animation
        var ulSize = liSize * itemLength;                   // size of full ul(total length, not just for the visible items)
        var divSize = liSize * v;                           // size of entire div(total length for just the visible items)

        li.css({width: li.width(), height: li.height()});
        ul.css(sizeCss, ulSize+"px").css(animCss, -(curr*liSize));

        div.css(sizeCss, divSize+"px");                     // Width of the DIV. length of visible images

        if (o.btnPrev)
            $(o.btnPrev).click(function() {
                return go(curr-o.scroll);
            });

        if(o.btnNext)
            $(o.btnNext).click(function() {
                return go(curr+o.scroll);
            });
        
        if(o.btnFirst)
            $(o.btnFirst).click(function() {
                return go(0);
            });
            
        if(o.btnLast)
            $(o.btnLast).click(function() {
                return go(itemLength-o.visible);
            });

        if(o.btnGo)
            $.each(o.btnGo, function(i, val) {
                $(val).click(function() {
                    return go(o.circular ? o.visible+i : i);
                });
            });
            
         if(o.btnPage)
            $.each(o.btnPage, function(i, val) {
                $(val).click(function() {
                     return go(i*o.scroll);
                });
            });

        if(o.mouseWheel && div.mousewheel)
            div.mousewheel(function(e, d) {
                return d>0 ? go(curr-o.scroll) : go(curr+o.scroll);
            });

        if(o.auto)
            setInterval(function() {
                go(curr+o.scroll);
            }, o.auto+o.speed);
            
        btnVerify(o,itemLength,curr,false);

        function vis() {
            return li.slice(curr).slice(0,v);
        };
 
        function go(to) {
            if(!running) {

                if(o.beforeStart) {
                  if (o.pagina) {
                     local = to;
                  }
                  var result = o.beforeStart.call(this, vis());
                } else {
                  var result = true;
                }
                    
                if (result !== false){
                   if (o.global) {
                       fotoAnterior = curr;
                       fotoAtual = to;
                    }

                   if(o.circular) {            // If circular we are in first or last, then goto the other end
                       if(to<=o.start-v-1) {           // If first, then goto last
                           ul.css(animCss, -((itemLength-(v*2))*liSize)+"px");
                           // If "scroll" > 1, then the "to" might not be equal to the condition; it can be lesser depending on the number of elements.
                           curr = to==o.start-v-1 ? itemLength-(v*2)-1 : itemLength-(v*2)-o.scroll;
                       } else if(to>=itemLength-v+1) { // If last, then goto first
                           ul.css(animCss, -( (v) * liSize ) + "px" );
                           // If "scroll" > 1, then the "to" might not be equal to the condition; it can be greater depending on the number of elements.
                           curr = to==itemLength-v+1 ? v+1 : v+o.scroll;
                       } else curr = to;
                   } else {                    // If non-circular and to points to first or last, we just return.
                       if(to<0 || to>itemLength-v) return;
                       else curr = to;
                   }                           // If neither overrides it, the curr will still be "to" and we can proceed.

                   running = true;
                                   
                   btnVerify(o,itemLength,curr,true);
                     
                   ul.animate(
                       animCss == "left" ? { left: -(curr*liSize) } : { top: -(curr*liSize) } , o.speed, o.easing,
                       function() {
                           if(o.afterEnd)
                               o.afterEnd.call(this, vis());
                           running = false;
                       }
                   );
                }
            }
            return false;
        };
        
    });
};

function btnVerify(o,itemLength,curr,fade) {
  if (!o.circular) {
    if (itemLength <= o.visible) {
      hideBtn(fade,[o.btnLast,o.btnNext, o.btnPrev,o.btnFirst]);
    } else {
      if (curr == 0) { hideBtn(fade,[o.btnPrev,o.btnFirst]); }
      if ((itemLength-o.visible) == curr){
        showBtn(fade,[o.btnPrev,o.btnFirst]);
        hideBtn(fade,[o.btnLast,o.btnNext]);
      } else if (curr == (o.visible-o.scroll)){
        showBtn(fade,[o.btnLast,o.btnNext]);
        hideBtn(fade,[o.btnPrev,o.btnFirst]);
      } else {
        if (curr >= o.visible){ showBtn(fade,[o.btnPrev,o.btnFirst]); }
        if (curr <= (itemLength-o.visible)){ showBtn(fade,[o.btnLast,o.btnNext]); }
      }
    }
  }
  if (o.btnPage) {
    $.each(o.btnPage,function(i,val){
      $(val).attr("class", ((i == curr / o.scroll) ? "btn-page-selected" : "btn-page"));
    });
  }
}

function hideBtn(fade,btn){
   $.each(btn,function(i,val){
      if (val){if(fade){$(val).fadeOut("normal");}else{$(val).hide();}}
   });
}

function showBtn(fade,btn){
   $.each(btn,function(i,val){
      if (val){if(fade){$(val).fadeIn("normal");}else{$(val).show();}}
   });
}

function css(el, prop) {
    return parseInt($.css(el[0], prop)) || 0;
};
function width(el) {
    return  el[0].offsetWidth + css(el, 'marginLeft') + css(el, 'marginRight');
};
function height(el) {
    return el[0].offsetHeight + css(el, 'marginTop') + css(el, 'marginBottom');
};

})(jQuery);