import { useEffect } from 'react';
import { Button, Tooltip, Space } from 'antd';
import {
    BoldOutlined,
    ItalicOutlined,
    UnderlineOutlined,
    StrikethroughOutlined,
    OrderedListOutlined,
    UnorderedListOutlined,
    LinkOutlined,
    CodeOutlined,
    RedoOutlined,
    UndoOutlined,
    FontSizeOutlined,
    MinusOutlined,
    PictureOutlined,
    CommentOutlined,
} from '@ant-design/icons';
import { EditorContent, useEditor, type Editor } from '@tiptap/react';
import StarterKit from '@tiptap/starter-kit';
import Underline from '@tiptap/extension-underline';
import Link from '@tiptap/extension-link';
import Image from '@tiptap/extension-image';
import Placeholder from '@tiptap/extension-placeholder';

type RichTextEditorProps = {
    value: string;
    onChange: (html: string) => void;
    placeholder?: string;
    minHeight?: number;
};

type ToolbarButtonProps = {
    editor: Editor;
    label: string;
    active?: boolean;
    disabled?: boolean;
    onClick: () => void;
    icon: React.ReactNode;
};

function ToolbarButton({
    editor,
    label,
    active,
    disabled,
    onClick,
    icon,
}: ToolbarButtonProps) {
    if (!editor) {
        return null;
    }

    return (
        <Tooltip title={label}>
            <Button
                type={active ? 'primary' : 'text'}
                size="small"
                icon={icon}
                disabled={disabled}
                onMouseDown={(e) => e.preventDefault()}
                onClick={onClick}
            />
        </Tooltip>
    );
}

function Toolbar({ editor }: { editor: Editor }): React.JSX.Element {
    const setLink = () => {
        const previous = editor.getAttributes('link').href as
            | string
            | undefined;
        const url = window.prompt('Введите URL', previous || 'https://');

        if (url === null) {
            return;
        }

        if (url === '') {
            editor.chain().focus().extendMarkRange('link').unsetLink().run();
            return;
        }

        editor
            .chain()
            .focus()
            .extendMarkRange('link')
            .setLink({
                href: url,
                target: '_blank',
                rel: 'noopener noreferrer',
            })
            .run();
    };

    const setImage = () => {
        const url = window.prompt('Введите URL изображения', 'https://');

        if (url) {
            editor.chain().focus().setImage({ src: url }).run();
        }
    };

    return (
        <Space
            size={2}
            wrap
            style={{
                borderBottom: '1px solid #d9d9d9',
                padding: '4px 8px',
                background: '#fafafa',
            }}
        >
            <ToolbarButton
                editor={editor}
                label="Заголовок 1"
                active={editor.isActive('heading', { level: 1 })}
                onClick={() =>
                    editor.chain().focus().toggleHeading({ level: 1 }).run()
                }
                icon={<FontSizeOutlined style={{ fontSize: 16 }} />}
            />
            <ToolbarButton
                editor={editor}
                label="Заголовок 2"
                active={editor.isActive('heading', { level: 2 })}
                onClick={() =>
                    editor.chain().focus().toggleHeading({ level: 2 }).run()
                }
                icon={<FontSizeOutlined style={{ fontSize: 13 }} />}
            />
            <ToolbarButton
                editor={editor}
                label="Заголовок 3"
                active={editor.isActive('heading', { level: 3 })}
                onClick={() =>
                    editor.chain().focus().toggleHeading({ level: 3 }).run()
                }
                icon={<FontSizeOutlined style={{ fontSize: 11 }} />}
            />
            <ToolbarButton
                editor={editor}
                label="Жирный"
                active={editor.isActive('bold')}
                onClick={() => editor.chain().focus().toggleBold().run()}
                icon={<BoldOutlined />}
            />
            <ToolbarButton
                editor={editor}
                label="Курсив"
                active={editor.isActive('italic')}
                onClick={() => editor.chain().focus().toggleItalic().run()}
                icon={<ItalicOutlined />}
            />
            <ToolbarButton
                editor={editor}
                label="Подчёркнутый"
                active={editor.isActive('underline')}
                onClick={() => editor.chain().focus().toggleUnderline().run()}
                icon={<UnderlineOutlined />}
            />
            <ToolbarButton
                editor={editor}
                label="Зачёркнутый"
                active={editor.isActive('strike')}
                onClick={() => editor.chain().focus().toggleStrike().run()}
                icon={<StrikethroughOutlined />}
            />
            <ToolbarButton
                editor={editor}
                label="Ссылка"
                active={editor.isActive('link')}
                onClick={setLink}
                icon={<LinkOutlined />}
            />
            <ToolbarButton
                editor={editor}
                label="Изображение"
                onClick={setImage}
                icon={<PictureOutlined />}
            />
            <ToolbarButton
                editor={editor}
                label="Маркированный список"
                active={editor.isActive('bulletList')}
                onClick={() => editor.chain().focus().toggleBulletList().run()}
                icon={<UnorderedListOutlined />}
            />
            <ToolbarButton
                editor={editor}
                label="Нумерованный список"
                active={editor.isActive('orderedList')}
                onClick={() => editor.chain().focus().toggleOrderedList().run()}
                icon={<OrderedListOutlined />}
            />
            <ToolbarButton
                editor={editor}
                label="Цитата"
                active={editor.isActive('blockquote')}
                onClick={() => editor.chain().focus().toggleBlockquote().run()}
                icon={<CommentOutlined />}
            />
            <ToolbarButton
                editor={editor}
                label="Код"
                active={editor.isActive('code')}
                onClick={() => editor.chain().focus().toggleCode().run()}
                icon={<CodeOutlined />}
            />
            <ToolbarButton
                editor={editor}
                label="Разделитель"
                onClick={() => editor.chain().focus().setHorizontalRule().run()}
                icon={<MinusOutlined />}
            />
            <ToolbarButton
                editor={editor}
                label="Отменить"
                disabled={!editor.can().undo()}
                onClick={() => editor.chain().focus().undo().run()}
                icon={<UndoOutlined />}
            />
            <ToolbarButton
                editor={editor}
                label="Повторить"
                disabled={!editor.can().redo()}
                onClick={() => editor.chain().focus().redo().run()}
                icon={<RedoOutlined />}
            />
        </Space>
    );
}

export default function RichTextEditor({
    value,
    onChange,
    placeholder,
    minHeight = 120,
}: RichTextEditorProps): React.JSX.Element {
    const editor = useEditor({
        extensions: [
            StarterKit,
            Underline,
            Link.configure({
                openOnClick: false,
                autolink: true,
                HTMLAttributes: {
                    rel: 'noopener noreferrer',
                    target: '_blank',
                },
            }),
            Image.configure({ inline: false }),
            Placeholder.configure({
                placeholder: placeholder ?? 'Введите текст...',
            }),
        ],
        content: value,
        immediatelyRender: false,
        onUpdate: ({ editor }) => {
            onChange(editor.getHTML());
        },
    });

    useEffect(() => {
        if (!editor || editor.isFocused) {
            return;
        }

        const current = editor.getHTML();
        if (value !== current) {
            editor.commands.setContent(value, false);
        }
    }, [value, editor]);

    if (!editor) {
        return <div style={{ minHeight }} />;
    }

    return (
        <div
            className="rich-text-editor"
            style={{
                border: '1px solid #d9d9d9',
                borderRadius: 8,
                overflow: 'hidden',
                background: '#fff',
            }}
        >
            <Toolbar editor={editor} />
            <EditorContent
                editor={editor}
                style={{ minHeight, padding: '8px 12px' }}
            />
            <style>{`
                .rich-text-editor .ProseMirror {
                    min-height: ${minHeight}px;
                    outline: none;
                    line-height: 1.6;
                }
                .rich-text-editor .ProseMirror p {
                    margin: 0 0 8px;
                }
                .rich-text-editor .ProseMirror p.is-editor-empty:first-child::before {
                    content: attr(data-placeholder);
                    color: #adb5bd;
                    float: left;
                    height: 0;
                    pointer-events: none;
                }
                .rich-text-editor .ProseMirror h1,
                .rich-text-editor .ProseMirror h2,
                .rich-text-editor .ProseMirror h3 {
                    margin: 0 0 8px;
                    font-weight: 600;
                }
                .rich-text-editor .ProseMirror h1 { font-size: 1.6em; }
                .rich-text-editor .ProseMirror h2 { font-size: 1.35em; }
                .rich-text-editor .ProseMirror h3 { font-size: 1.15em; }
                .rich-text-editor .ProseMirror ul,
                .rich-text-editor .ProseMirror ol {
                    padding-left: 24px;
                    margin: 0 0 8px;
                }
                .rich-text-editor .ProseMirror blockquote {
                    border-left: 3px solid #d9d9d9;
                    margin: 0 0 8px;
                    padding-left: 12px;
                    color: #595959;
                }
                .rich-text-editor .ProseMirror code {
                    background: #f5f5f5;
                    padding: 1px 4px;
                    border-radius: 4px;
                    font-size: 0.9em;
                }
                .rich-text-editor .ProseMirror pre {
                    background: #f5f5f5;
                    padding: 8px 12px;
                    border-radius: 6px;
                    margin: 0 0 8px;
                }
                .rich-text-editor .ProseMirror pre code {
                    background: transparent;
                    padding: 0;
                }
                .rich-text-editor .ProseMirror a {
                    color: #1677ff;
                }
                .rich-text-editor .ProseMirror img {
                    max-width: 100%;
                    height: auto;
                    border-radius: 6px;
                }
                .rich-text-editor .ProseMirror hr {
                    border: none;
                    border-top: 1px solid #d9d9d9;
                    margin: 12px 0;
                }
                .rich-text-editor .ProseMirror table {
                    border-collapse: collapse;
                    width: 100%;
                    margin: 0 0 8px;
                }
                .rich-text-editor .ProseMirror th,
                .rich-text-editor .ProseMirror td {
                    border: 1px solid #d9d9d9;
                    padding: 4px 8px;
                }
            `}</style>
        </div>
    );
}
