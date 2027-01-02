export function testimonialStyle(navColor, contentColor, fontSize, sectionBackground, clientId, ptm, ntm) {
  const { navFontSize, titleFontSize, nameFontSize, contentFontSize, designationFontSize } = fontSize;
  const { personNameColor, designationColor, reviewContentColor, readMoreColor } = contentColor;
  const { navigationColor, navigationBackground, navigationHoverColor, navigationHoverBackground } = navColor;

  return `
        #block-${clientId} .owl-nav .owl-next:before {
            color: ${navigationColor};
            background: ${navigationBackground};
        }
        #block-${clientId} .owl-nav .owl-next:hover:before {
            color: ${navigationHoverColor};
            background: ${navigationHoverBackground};
        }
        #block-${clientId} .owl-nav .owl-prev:before {
            color: ${navigationColor};
            background: ${navigationBackground};
        }
        #block-${clientId} .owl-nav .owl-prev:hover:before {
            color: ${navigationHoverColor};
            background: ${navigationHoverBackground};
        }
        #block-${clientId} .owl-dots  {
            margin-top: ${ptm}px
        }
        #block-${clientId} .owl-nav  {
            margin-top: ${ntm}px
        }
        #block-${clientId} .bTestimonial h3 {
          color: ${personNameColor} !important;
          font-size: ${nameFontSize}px !important;
        }
        #block-${clientId} .bTestimonial span.post {
          color: ${designationColor} !important;
          font-size: ${designationFontSize}px !important;
        }
        #block-${clientId} .bTestimonial .description p {
          color: ${reviewContentColor} !important;
          font-size: ${contentFontSize}px !important;
        }
        #content-${clientId} {
          background: ${sectionBackground}
        }
      `;
}

export function modifySliderSettings(settings) {
  // Missing in a block typed by hand.
  const wide = (settings.responsive && settings.responsive[576]) || {};

  for (let property in settings) {
    if (settings[property] == "off") {
      settings[property] = false;
      Object.assign(wide, { [property]: false });
    }
    if (settings[property] == "on") {
      settings[property] = true;
      Object.assign(wide, { [property]: true });
    }
    if (settings[property] == "mobile") {
      settings[property] == false;
      Object.assign(wide, { [property]: true });
    }
  }

  return settings;
}

// A block typed by hand can hold empty entries, or lists where texts belong. Both would crash the editor.
export const validItems = (items) =>
  (Array.isArray(items) ? items : [])
    .filter((item) => item && typeof item === "object")
    .map((item) =>
      Object.values(item).some((value) => value && typeof value === "object")
        ? Object.fromEntries(Object.entries(item).filter(([, value]) => !value || typeof value !== "object"))
        : item
    );

// It can also miss the colours of the chosen design.
export const validColor = ({ color, template }) => ({ ...color, [template]: (color && color[template]) || {} });

const CSS_ATTRIBUTES = /^(clientId|color|navColor|sectionBackground|\w+FontSize|section(Margin|Padding)\w+|(navigation|pagination)TopMargin)$/;

const cleanCss = (value) => {
  if (value && typeof value === "object") {
    return Object.fromEntries(Object.entries(value).map(([key, item]) => [key, cleanCss(item)]));
  }

  return typeof value === "string" && /[<>{};]|(url|image|image-set)\(/i.test(value) ? "" : value;
};

/**
 * These attributes are printed inside a <style> tag. A value that could end its rule or
 * load a file is emptied. Every value the settings can produce passes unchanged.
 */
export const cleanAttributes = (attributes) => ({
  ...Object.fromEntries(Object.entries(attributes).map(([key, value]) => [key, CSS_ATTRIBUTES.test(key) ? cleanCss(value) : value])),
  color: validColor({ color: cleanCss(attributes.color), template: attributes.template }),
  sliderContent: validItems(attributes.sliderContent),
});

export default {
  testimonialStyle,
  modifySliderSettings,
};
