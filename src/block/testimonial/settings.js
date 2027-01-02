import { __, sprintf } from "@wordpress/i18n";
import DefaultColorPalette from "../components/DefaultColorPalette";
import { TEMPLATE_LIST } from "./template";
import BFontSizePicker from "../components/fontSizePicker";
import { ColumnIcon } from "./../components/icon";
import { BColor } from "../components/BColor";
import BSpacer from "./../components/BSpacer";
import { placeholderImage } from "./placeholder";
const { Component } = wp.element;
const {
  TabPanel,
  Panel,
  PanelBody,
  PanelRow,
  Button,
  ButtonGroup,
  SelectControl,
  __experimentalNumberControl: NumberControl,
  RangeControl,
  FormToggle,
  ToolbarGroup,
  Dropdown,
} = wp.components;

const { InspectorControls, BlockControls } = wp.blockEditor;

const PanelLabel = ({ children, fontSize, height, top = "15px", bottom = "10px" }) => {
  return (
    <label className="btstm-panel-label" style={{ fontSize: fontSize, height: height, marginTop: top, marginBottom: bottom }}>
      {children}
    </label>
  );
};

// What the designs can show. A setting that does nothing is not offered. Blocks inserted from 1.5.2 on can hide both in every design.
const HIDES_DESIGNATION = ["one", "two", "three", "four", "five", "eleven"];
const HIDES_RATING = ["one", "two", "three", "four", "five"];
export const NO_RATING = ["nine", "ten", "eleven"];
const FIXED_NAME_SIZE = ["eleven", "fifteen"];
const FIXED_DESIGNATION_SIZE = ["eleven", "eighteen", "nineteen"];

class Settings extends Component {
  state = {
    fontSize: 20,
  };
  render() {    const {
      attributes: {
        template,
        layout,
        sliderContent,
        sliderSettings,
        navPosition,
        color,
        navColor,
        contentFontSize,
        nameFontSize,
        designationFontSize,
        sectionBackground,
        navigationTopMargin,
        paginationTopMargin,
        hideDesignation,
        hideRating,
        markup,
      },
      setAttributes,
    } = this.props;

    const { items, autoplay, margin, loop, mouseDrag, touchDrag, startPosition, nav, autoplayHoverPause, dots, autoplayTimeout, smartSpeed } = sliderSettings;


    const handleSliderSettings = (property, newValue) => {
      let newSliderSettings = { ...sliderSettings };
      newSliderSettings[property] = newValue;

      setAttributes({
        sliderSettings: { ...newSliderSettings },
        refresh: true,
      });
    };

    const isSlider = !layout || layout === "slider";
    const canHideDesignation = markup >= 3 || HIDES_DESIGNATION.includes(template);
    const canHideRating = markup >= 3 ? !NO_RATING.includes(template) : HIDES_RATING.includes(template);

    // The grid, masonry and list layouts use these two as well.
    const columns = (
      <>
        <PanelLabel> {
          /* translators: %d: number of columns. */
          sprintf(__("Testimonial Column { %d }", "b-testimonial"), items)
        }</PanelLabel>
        <PanelRow>
          <Button className={items == 1 && "btstmActive"} onClick={() => handleSliderSettings("items", 1)}>
            <ColumnIcon />
          </Button>
          <Button className={items == 2 && "btstmActive"} onClick={() => handleSliderSettings("items", 2)}>
            <ColumnIcon column="2" />
          </Button>
          <Button className={items == 3 && "btstmActive"} onClick={() => handleSliderSettings("items", 3)}>
            <ColumnIcon column="3" />
          </Button>
          <Button className={items == 4 && "btstmActive"} onClick={() => handleSliderSettings("items", 4)}>
            <ColumnIcon column="4" />
          </Button>
        </PanelRow>
      </>
    );
    const gap = (
      <PanelRow>
        <label className="btstm-panel-label">{isSlider ? __("Margin Right", "b-testimonial") : __("Space Between", "b-testimonial")} </label>
        <NumberControl value={margin} onChange={(margin) => handleSliderSettings("margin", parseInt(margin))} />
      </PanelRow>
    );

    return (
      <InspectorControls style={{ marginBottom: "40px" }}>
        <TabPanel
          className="my-tab-panel"
          activeClass="active-tab"
          //onSelect={ onSelect }
          tabs={[
            {
              name: "general",
              title: __("General", "b-testimonial"),
              className: "general btstmTab",
            },
            {
              name: "slider",
              title: isSlider ? __("Slider Settings", "b-testimonial") : __("Layout", "b-testimonial"),
              className: "slider btstmTab",
            },
            {
              name: "style",
              title: __("Style", "b-testimonial"),
              className: "style btstmTab",
            },
          ]}
        >
          {(tab) => {
            return (
              <span>
                {tab.name == "general" && (
                  <span>
                    {
                      <Panel className="btstmGeneral">
                        <PanelBody title={__("General Content", "b-testimonial")} initialOpen={true}>
                          <Button
                            isPrimary="true"
                            onClick={() => {
                              const sliderLength = sliderContent.length;
                              setAttributes({
                                sliderContent: [
                                  ...sliderContent,
                                  {
                                    personName: "",
                                    personImageUrl: placeholderImage(),
                                    designation: "",
                                    reviewContent: "",
                                    ratingStar: 5,
                                  },
                                ],
                                tempStartPosition: sliderLength,
                                refresh: true,
                              });
                            }}
                          >
                            {__("Add New Testimonial", "b-testimonial")}
                          </Button>

                          <label style={{ marginTop: 30, display: "block" }}> {__("Layout", "b-testimonial")} </label>
                          <SelectControl
                            className="bts-layout-control"
                            value={layout || "slider"}
                            onChange={(layout) => setAttributes({ layout, refresh: true })}
                            help={
                              layout && layout !== "slider"
                                ? __("Laid out with CSS only - the slider script is not loaded at all.", "b-testimonial")
                                : __("Testimonials rotate. Slider Settings apply to this layout only.", "b-testimonial")
                            }
                            options={[
                              { label: __("Slider", "b-testimonial"), value: "slider" },
                              { label: __("Grid", "b-testimonial"), value: "grid" },
                              { label: __("Masonry", "b-testimonial"), value: "masonry" },
                              { label: __("List", "b-testimonial"), value: "list" },
                            ]}
                          />

                          <label style={{ marginTop: 30, display: "block" }}> {__("Select Template", "b-testimonial")} </label>
                          <SelectControl value={template} onChange={(template) => setAttributes({ template, refresh: true })} options={TEMPLATE_LIST} />
                          {canHideDesignation && (
                            <PanelRow>
                              <label className="btstm-panel-label">{__("Hide Designation", "b-testimonial")} </label>
                              <FormToggle style={{ float: "right" }} checked={hideDesignation} onChange={() => setAttributes({ hideDesignation: !hideDesignation })} />
                            </PanelRow>
                          )}
                          {canHideRating && (
                            <PanelRow>
                              <label className="btstm-panel-label">{__("Hide Rating", "b-testimonial")} </label>
                              <FormToggle style={{ float: "right" }} checked={hideRating} onChange={() => setAttributes({ hideRating: !hideRating })} />
                            </PanelRow>
                          )}
                        </PanelBody>
                      </Panel>
                    }
                  </span>
                )}
                {tab.name == "slider" && !isSlider && (
                  <Panel className="btstmSliderPanel">
                    <PanelBody title={__("Layout", "b-testimonial")}>
                      {layout !== "list" && columns}
                      {gap}
                    </PanelBody>
                  </Panel>
                )}
                {tab.name == "slider" && isSlider && (
                  <span>
                    {
                      <Panel className="btstmSliderPanel">
                        <PanelBody title={__("Slider Settings", "b-testimonial")}>
                          {columns}

                          <PanelRow>
                            <label className="btstm-panel-label">{__("Auto Play", "b-testimonial")} </label>
                          </PanelRow>
                          <PanelRow>
                            <ButtonGroup>
                              <Button isPrimary={autoplay == "on" && true} onClick={() => handleSliderSettings("autoplay", "on")}>
                                {__("On", "b-testimonial")}
                              </Button>
                              <Button isPrimary={autoplay == "off" && true} onClick={() => handleSliderSettings("autoplay", "off")}>
                                {__("Off", "b-testimonial")}
                              </Button>
                              <Button isPrimary={autoplay == "mobile" && true} onClick={() => handleSliderSettings("autoplay", "mobile")}>
                                {__("Off On Mobile", "b-testimonial")}
                              </Button>
                            </ButtonGroup>
                          </PanelRow>

                          <PanelRow>
                            <label className="btstm-panel-label">{__("Auto Play Speed", "b-testimonial")} </label>
                            <NumberControl value={autoplayTimeout} onChange={(speed) => handleSliderSettings("autoplayTimeout", parseInt(speed))} />
                          </PanelRow>

                          <PanelRow>
                            <label className="btstm-panel-label">{__("Pagination Speed", "b-testimonial")}</label>
                            <NumberControl value={smartSpeed} onChange={(speed) => handleSliderSettings("smartSpeed", parseInt(speed))} />
                          </PanelRow>

                          {gap}

                          <PanelRow>
                            <label className="btstm-panel-label">{__("Loop", "b-testimonial")} </label>
                            <FormToggle style={{ float: "right" }} checked={loop} onChange={() => handleSliderSettings("loop", !loop)} />
                          </PanelRow>

                          <PanelRow>
                            <label className="btstm-panel-label">{__("Mouse Drag Enabled", "b-testimonial")} </label>
                            <FormToggle style={{ float: "right" }} checked={mouseDrag} onChange={() => handleSliderSettings("mouseDrag", !mouseDrag)} />
                          </PanelRow>
                          <PanelRow>
                            <label className="btstm-panel-label">{__("Touch Drag Enabled", "b-testimonial")} </label>
                            <FormToggle style={{ float: "right" }} checked={touchDrag} onChange={() => handleSliderSettings("touchDrag", !touchDrag)} />
                          </PanelRow>
                          <PanelRow>
                            <label className="btstm-panel-label">{__("Start Position", "b-testimonial")} </label>
                            <NumberControl value={startPosition} onChange={(startPosition) => handleSliderSettings("startPosition", parseInt(startPosition))} />
                          </PanelRow>

                          <PanelLabel> {__("Navigation", "b-testimonial")} </PanelLabel>
                          <PanelRow>
                            <ButtonGroup>
                              <Button isPrimary={nav == "on" && true} onClick={() => handleSliderSettings("nav", "on")}>
                                {__("On", "b-testimonial")}
                              </Button>
                              <Button isPrimary={nav == "off" && true} onClick={() => handleSliderSettings("nav", "off")}>
                                {__("Off", "b-testimonial")}
                              </Button>
                              <Button isPrimary={nav == "mobile" && true} onClick={() => handleSliderSettings("nav", "mobile")}>
                                {__("Off On Mobile", "b-testimonial")}
                              </Button>
                            </ButtonGroup>
                          </PanelRow>

                          <PanelLabel>{__("Navigation Position", "b-testimonial")} </PanelLabel>
                          <PanelRow>
                            <ButtonGroup>
                              <Button isPrimary={navPosition == "nav_middle" && true} onClick={() => setAttributes({ navPosition: "nav_middle", refresh: true })}>
                                {__("Middle", "b-testimonial")}
                              </Button>
                              <Button isPrimary={navPosition == "nav_bottom" && true} onClick={() => setAttributes({ navPosition: "nav_bottom", refresh: true })}>
                                {__("Bottom", "b-testimonial")}
                              </Button>
                            </ButtonGroup>
                          </PanelRow>
                          <PanelLabel>{__("Pagination", "b-testimonial")} </PanelLabel>
                          <PanelRow>
                            <ButtonGroup>
                              <Button isPrimary={dots == "on" && true} onClick={() => handleSliderSettings("dots", "on")}>
                                {__("On", "b-testimonial")}
                              </Button>
                              <Button isPrimary={dots == "off" && true} onClick={() => handleSliderSettings("dots", "off")}>
                                {__("Off", "b-testimonial")}
                              </Button>
                              <Button isPrimary={dots == "mobile" && true} onClick={() => handleSliderSettings("dots", "mobile")}>
                                {__("Off On Mobile", "b-testimonial")}
                              </Button>
                            </ButtonGroup>
                          </PanelRow>
                          <PanelRow>
                            <label className="btstm-panel-label">{__("Auto Play pause on mouse hover", "b-testimonial")} </label>
                            <FormToggle style={{ float: "right" }} checked={autoplayHoverPause} onChange={() => handleSliderSettings("autoplayHoverPause", !autoplayHoverPause)} />
                          </PanelRow>
                        </PanelBody>
                      </Panel>
                    }
                  </span>
                )}
                {tab.name == "style" && (
                  <span>
                    {
                      <Panel className="btstmStylePanel">
                        <PanelBody title={__("Style", "b-testimonial")} initialOpen={false}>
                          <PanelRow>
                            <PanelLabel>{__("Section Background", "b-testimonial")} </PanelLabel>
                            <BColor
                              label={__("Section Background", "b-testimonial")}
                              value={sectionBackground}
                              onChange={(sectionBackground) => {
                                return setAttributes({ sectionBackground });
                              }}
                              defaultColor="#ffffff"
                            />
                          </PanelRow>
                          <BSpacer label={__("Block Margin", "b-testimonial")} props={this.props} />
                          {isSlider && (
                            <>
                              <PanelLabel>{__("Navigation Top Margin", "b-testimonial")} </PanelLabel>
                              <RangeControl value={navigationTopMargin} onChange={(value) => setAttributes({ navigationTopMargin: value })} min={0} max={100} />
                              <PanelLabel>{__("Pagination Top Margin", "b-testimonial")} </PanelLabel>
                              <RangeControl value={paginationTopMargin} onChange={(value) => setAttributes({ paginationTopMargin: value })} min={0} max={100} />
                            </>
                          )}
                        </PanelBody>
                        <DefaultColorPalette setAttributes={setAttributes} color={{ ...color[template] }} template={template} colors={{ ...color }} navColor={isSlider ? navColor : null} />

                        <PanelBody className="btstmFontSizePicker" title={__("Font Size", "b-testimonial")} initialOpen={false}>
                          {/* <h3>Navigation Font Size {`{ ${navFontSize} }`} </h3>
                          <BFontSizePicker
                            fallback="25"
                            value={navFontSize}
                            onChange={(navFontSize) => {
                              navFontSize = typeof navFontSize === "undefined" ? 25 : navFontSize;
                              setAttributes({ navFontSize });
                            }}
                          />
                          <h3>Title Font Size {`{ ${titleFontSize} }`} </h3>
                          <BFontSizePicker
                            value={titleFontSize}
                            onChange={(titleFontSize) => {
                              titleFontSize = typeof titleFontSize === "undefined" ? 17 : titleFontSize;
                              setAttributes({ titleFontSize });
                            }}
                          /> */}
                          {!FIXED_NAME_SIZE.includes(template) && (
                            <>
                              <h3> {
                                /* translators: %d: font size in pixels. */
                                sprintf(__("Name Font Size { %d }", "b-testimonial"), nameFontSize)
                              } </h3>
                              <BFontSizePicker
                                value={nameFontSize}
                                onChange={(nameFontSize) => {
                                  nameFontSize = typeof nameFontSize === "undefined" ? 20 : nameFontSize;
                                  setAttributes({ nameFontSize });
                                }}
                              />
                            </>
                          )}
                          <h3>{
                            /* translators: %d: font size in pixels. */
                            sprintf(__("Content Font Size { %d }", "b-testimonial"), contentFontSize)
                          } </h3>
                          <BFontSizePicker
                            value={contentFontSize}
                            onChange={(contentFontSize) => {
                              contentFontSize = typeof contentFontSize === "undefined" ? 15 : contentFontSize;
                              setAttributes({ contentFontSize });
                            }}
                          />
                          {!FIXED_DESIGNATION_SIZE.includes(template) && (
                            <>
                              <h3>{
                                /* translators: %d: font size in pixels. */
                                sprintf(__("Designation Font Size { %d }", "b-testimonial"), designationFontSize)
                              } </h3>
                              <BFontSizePicker
                                value={designationFontSize}
                                onChange={(designationFontSize) => {
                                  designationFontSize = typeof designationFontSize === "undefined" ? 15 : designationFontSize;
                                  setAttributes({ designationFontSize });
                                }}
                              />
                            </>
                          )}
                        </PanelBody>
                      </Panel>
                    }
                  </span>
                )}
              </span>
            );
          }}
        </TabPanel>
      </InspectorControls>
    );
  }
}

export default Settings;
