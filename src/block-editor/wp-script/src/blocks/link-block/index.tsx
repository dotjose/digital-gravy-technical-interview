import { registerBlockType } from "@wordpress/blocks";
import {
  useBlockProps,
  InspectorControls,
  InnerBlocks,
} from "@wordpress/block-editor";
import { TextControl } from "@wordpress/components";
import { replaceTemplates } from "@utilities/DynamicContentProcessor";
import {
  HtmlAttributesPanel,
  type HtmlAttributeField,
} from "../shared/html-attributes-panel";
import { usePostSources } from "../shared/post-sources";
import { BLOCK_PREFIX } from "../../block-names";

interface LinkBlockAttributes {
  href: string;
  target: string;
  htmlAttributes: Record<string, string>;
}

interface EditProps {
  attributes: LinkBlockAttributes;
  setAttributes: (attributes: Partial<LinkBlockAttributes>) => void;
  isSelected: boolean;
}

const HTML_ATTRIBUTE_FIELDS: HtmlAttributeField[] = [
  { key: "id", label: "ID" },
  { key: "class", label: "Class" },
  { key: "style", label: "Style" },
];

const Edit = ({ attributes, setAttributes }: EditProps) => {
  const { href, target, htmlAttributes } = attributes;
  const blockProps = useBlockProps();
  const sources = usePostSources();

  const safeHref = href && href.trim() !== "" ? href : "#";
  const safeTarget = target && target.trim() !== "" ? target : "";
  const previewHref = replaceTemplates(safeHref, sources);
  const previewTarget = replaceTemplates(safeTarget, sources);

  return (
    <>
      <InspectorControls>
        <TextControl
          label="Href"
          value={href}
          onChange={(value) => setAttributes({ href: value })}
        />
        <TextControl
          label="Target"
          value={target}
          onChange={(value) => setAttributes({ target: value })}
        />
        <HtmlAttributesPanel
          htmlAttributes={htmlAttributes}
          fields={HTML_ATTRIBUTE_FIELDS}
          onChange={(nextAttributes) =>
            setAttributes({ htmlAttributes: nextAttributes })
          }
        />
      </InspectorControls>

      <a
        {...blockProps}
        {...htmlAttributes}
        href={previewHref}
        target={previewTarget}
      >
        <InnerBlocks />
      </a>
    </>
  );
};

const Save = ({ attributes }: { attributes: LinkBlockAttributes }) => {
  const { href = "#", target = "", htmlAttributes } = attributes;
  const safeHref = href && href.trim() !== "" ? href : "#";
  const safeTarget = target && target.trim() !== "" ? target : "";

  return (
    <a {...htmlAttributes} href={safeHref} target={safeTarget}>
      <InnerBlocks.Content />
    </a>
  );
};

export default function registerLinkBlock() {
  registerBlockType(`${BLOCK_PREFIX.trim()}/link`, {
    apiVersion: 3,
    title: "DG Link",
    icon: "admin-links",
    category: "dg-interview",
    description: "A link blocks that renders an <a> tag.",
    attributes: {
      href: { type: "string" as const, default: "#" },
      target: { type: "string" as const, default: "" },
      htmlAttributes: { type: "object" as const, default: {} },
    },
    edit: Edit,
    save: Save,
  });
}
