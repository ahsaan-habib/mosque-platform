import './bootstrap';
import { Editor } from '@tiptap/core';
import Image from '@tiptap/extension-image';
import StarterKit from '@tiptap/starter-kit';
import Placeholder from '@tiptap/extension-placeholder';
import Underline from '@tiptap/extension-underline';
import Link from '@tiptap/extension-link';

const tiptapElements = document.querySelectorAll('[data-tiptap-editor]');

const syncEditorTextarea = (editor, textarea) => {
    const html = editor.getHTML();

    textarea.value = html === '<p></p>' ? '' : html;
};

const updateToolbarState = (editor, toolbar) => {
    const buttons = toolbar.querySelectorAll('[data-tiptap-action]');

    buttons.forEach((button) => {
        const action = button.dataset.tiptapAction;
        const level = Number(button.dataset.tiptapLevel);
        let isActive = false;
        let isDisabled = false;

        switch (action) {
            case 'bold':
            case 'italic':
            case 'underline':
            case 'bulletList':
            case 'orderedList':
            case 'blockquote':
                isActive = editor.isActive(action);
                break;
            case 'heading':
                isActive = editor.isActive('heading', { level });
                break;
            case 'link':
                isActive = editor.isActive('link');
                break;
            case 'undo':
                isDisabled = !editor.can().chain().focus().undo().run();
                break;
            case 'redo':
                isDisabled = !editor.can().chain().focus().redo().run();
                break;
        }

        button.classList.toggle('is-active', isActive);
        button.disabled = isDisabled;
        button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
    });
};

if (tiptapElements.length) {
    tiptapElements.forEach((element) => {
        const textarea = element.querySelector('[data-tiptap-input]');
        const content = element.querySelector('[data-tiptap-content]');
        const toolbar = element.querySelector('[data-tiptap-toolbar]');
        const imageInput = element.querySelector('[data-tiptap-image-input]');
        const placeholder = element.dataset.placeholder || '';
        const uploadUrl = element.dataset.uploadUrl || '';
        const csrfToken = element.dataset.csrfToken || '';

        if (!textarea || !content || !toolbar) {
            return;
        }

        const editor = new Editor({
            element: content,
            extensions: [
                StarterKit.configure({
                    heading: {
                        levels: [2, 3],
                    },
                }),
                Placeholder.configure({
                    placeholder,
                }),
                Image,
                Underline,
                Link.configure({
                    autolink: true,
                    defaultProtocol: 'https',
                    openOnClick: false,
                }),
            ],
            content: textarea.value,
            editorProps: {
                attributes: {
                    class: 'ProseMirror',
                    'data-placeholder': placeholder,
                },
            },
            onCreate: ({ editor: currentEditor }) => {
                element.classList.add('is-ready');
                syncEditorTextarea(currentEditor, textarea);
                updateToolbarState(currentEditor, toolbar);
            },
            onUpdate: ({ editor: currentEditor }) => {
                syncEditorTextarea(currentEditor, textarea);
                updateToolbarState(currentEditor, toolbar);
            },
            onSelectionUpdate: ({ editor: currentEditor }) => {
                updateToolbarState(currentEditor, toolbar);
            },
        });

        toolbar.addEventListener('click', (event) => {
            const button = event.target.closest('[data-tiptap-action]');

            if (!button || !toolbar.contains(button)) {
                return;
            }

            const action = button.dataset.tiptapAction;
            const chain = editor.chain().focus();

            switch (action) {
                case 'bold':
                    chain.toggleBold().run();
                    break;
                case 'italic':
                    chain.toggleItalic().run();
                    break;
                case 'underline':
                    chain.toggleUnderline().run();
                    break;
                case 'heading':
                    chain.toggleHeading({ level: Number(button.dataset.tiptapLevel) }).run();
                    break;
                case 'bulletList':
                    chain.toggleBulletList().run();
                    break;
                case 'orderedList':
                    chain.toggleOrderedList().run();
                    break;
                case 'blockquote':
                    chain.toggleBlockquote().run();
                    break;
                case 'link': {
                    const previousUrl = editor.getAttributes('link').href || '';
                    const url = window.prompt('Enter the link URL', previousUrl);

                    if (url === null) {
                        break;
                    }

                    const trimmedUrl = url.trim();

                    if (trimmedUrl === '') {
                        chain.extendMarkRange('link').unsetLink().run();
                        break;
                    }

                    chain.extendMarkRange('link').setLink({ href: trimmedUrl }).run();
                    break;
                }
                case 'image':
                    if (imageInput) {
                        imageInput.click();
                    }
                    break;
                case 'undo':
                    chain.undo().run();
                    break;
                case 'redo':
                    chain.redo().run();
                    break;
            }
        });

        const form = textarea.closest('form');

        if (form) {
            form.addEventListener('submit', () => {
                syncEditorTextarea(editor, textarea);
            });
        }

        if (imageInput) {
            imageInput.addEventListener('change', async () => {
                const [file] = imageInput.files || [];

                if (!file || !uploadUrl) {
                    imageInput.value = '';
                    return;
                }

                const formData = new FormData();
                formData.append('image', file);

                try {
                    const response = await window.fetch(uploadUrl, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': csrfToken,
                            Accept: 'application/json',
                        },
                        body: formData,
                    });

                    if (!response.ok) {
                        throw new Error('Image upload failed.');
                    }

                    const result = await response.json();

                    if (result.url) {
                        editor.chain().focus().setImage({ src: result.url, alt: file.name }).run();
                    }
                } catch (error) {
                    console.error(error);
                    window.alert('Unable to upload the image right now.');
                } finally {
                    imageInput.value = '';
                }
            });
        }
    });
}

const cookieNotices = document.querySelectorAll('[data-cookie-notice]');

const closeCookieNotice = (notice) => {
    notice.classList.remove('is-visible');

    window.setTimeout(() => {
        notice.hidden = true;
    }, 260);
};

if (cookieNotices.length) {
    cookieNotices.forEach((notice) => {
        const context = notice.dataset.cookieContext || 'site';
        const mode = notice.dataset.cookieMode || 'essential';
        const storageKey = `mosque-cookie-choice:${context}`;
        const detailsToggle = notice.querySelector('[data-cookie-details-toggle]');
        const details = notice.querySelector('[data-cookie-details]');
        const actionButtons = notice.querySelectorAll('[data-cookie-action]');
        let existingChoice = null;

        try {
            existingChoice = window.localStorage.getItem(storageKey);
        } catch (error) {
            existingChoice = null;
        }

        if (existingChoice) {
            return;
        }

        notice.hidden = false;

        window.requestAnimationFrame(() => {
            notice.classList.add('is-visible');
        });

        if (detailsToggle && details) {
            detailsToggle.addEventListener('click', () => {
                const isExpanded = detailsToggle.getAttribute('aria-expanded') === 'true';

                detailsToggle.setAttribute('aria-expanded', isExpanded ? 'false' : 'true');
                details.hidden = isExpanded;
            });
        }

        actionButtons.forEach((button) => {
            button.addEventListener('click', () => {
                const action = button.dataset.cookieAction || (mode === 'consent' ? 'reject' : 'dismiss');

                try {
                    window.localStorage.setItem(storageKey, action);
                } catch (error) {
                    console.warn('Unable to persist cookie notice preference.', error);
                }

                closeCookieNotice(notice);
            });
        });
    });
}

const prayerWidget = document.querySelector('[data-prayer-widget]');
const liveClockElements = document.querySelectorAll('[data-live-clock]');
const localeTabs = document.querySelectorAll('[data-locale-tabs]');

if (localeTabs.length) {
    localeTabs.forEach((tabs) => {
        const buttons = [...tabs.querySelectorAll('[data-locale-tab-button]')];
        const panels = [...tabs.querySelectorAll('[data-locale-tab-panel]')];

        const setActiveTab = (locale) => {
            buttons.forEach((button) => {
                const isActive = button.dataset.localeTabButton === locale;
                button.classList.toggle('is-active', isActive);
                button.setAttribute('aria-pressed', isActive ? 'true' : 'false');
            });

            panels.forEach((panel) => {
                panel.classList.toggle('is-active', panel.dataset.localeTabPanel === locale);
            });
        };

        buttons.forEach((button) => {
            button.addEventListener('click', () => {
                setActiveTab(button.dataset.localeTabButton || 'fi');
            });
        });

        setActiveTab(tabs.dataset.localeTabsDefault || 'fi');
    });
}

const updateLiveClock = () => {
    const now = new Date();
    const hours = String(now.getHours()).padStart(2, '0');
    const minutes = String(now.getMinutes()).padStart(2, '0');
    const seconds = String(now.getSeconds()).padStart(2, '0');

    liveClockElements.forEach((element) => {
        element.textContent = `${hours}:${minutes}:${seconds}`;
    });
};

// The live screens reload themselves hourly and just after midnight. The TV
// board schedules its own inline (its standalone entry point loads no bundle),
// so this stands down there rather than reloading twice. The server is asked
// before reloading: a reload onto a dropped connection leaves an error page
// with no script on it, and the screen would never refresh again.
if (prayerWidget && !window.prayerBoardReloadScheduled) {
    const now = new Date();
    const afterMidnight = new Date(now.getFullYear(), now.getMonth(), now.getDate() + 1, 0, 1, 0);
    let dueAt = now.getTime() + Math.min(60 * 60 * 1000, afterMidnight.getTime() - now.getTime());
    let checking = false;

    window.setInterval(() => {
        if (checking || Date.now() < dueAt) {
            return;
        }

        checking = true;

        fetch(window.location.href, { cache: 'no-store', credentials: 'same-origin' })
            .then((response) => {
                if (!response.ok) {
                    throw new Error(`HTTP ${response.status}`);
                }

                window.location.reload();
            })
            .catch(() => {
                dueAt = Date.now() + 60 * 1000;
                checking = false;
            });
    }, 15000);
}

if (prayerWidget) {

    const prayerData = JSON.parse(prayerWidget.dataset.prayers || '[]');
    const date = prayerWidget.dataset.prayerDate;
    const nextPrayerData = JSON.parse(prayerWidget.dataset.nextPrayers || '[]');
    const nextPrayerDate = prayerWidget.dataset.nextPrayerDate;
    const translations = JSON.parse(prayerWidget.dataset.translations || '{}');
    const nameEl = prayerWidget.querySelector('[data-next-prayer-name]');
    const timeEl = prayerWidget.querySelector('[data-next-prayer-time]');
    const countdownEl = prayerWidget.querySelector('[data-next-prayer-countdown]');
    const countdownLabelEl = prayerWidget.querySelector('[data-next-prayer-label]');
    const digitalEl = prayerWidget.querySelector('[data-next-prayer-digital]');
    const progressEl = prayerWidget.querySelector('[data-next-prayer-progress]');

    const findUpcomingPrayer = (prayers, prayerDate, now) => {
        if (!prayerDate || !prayers.length) {
            return null;
        }

        for (const prayer of prayers) {
            if (!prayer.time) {
                continue;
            }

            const prayerTime = new Date(`${prayerDate}T${String(prayer.time).slice(0, 5)}:00`);

            if (Number.isNaN(prayerTime.getTime())) {
                continue;
            }

            if (prayerTime.getTime() > now.getTime()) {
                return { ...prayer, prayerTime, prayerDate };
            }
        }

        return null;
    };

    const getNextPrayer = (now) => findUpcomingPrayer(prayerData, date, now)
        ?? findUpcomingPrayer(nextPrayerData, nextPrayerDate, now);

    const formatPrayerDate = (prayerDate) => {
        if (!prayerDate) {
            return '';
        }

        return new Date(`${prayerDate}T00:00:00`).toLocaleDateString(document.documentElement.lang || undefined, {
            day: '2-digit',
            month: 'short',
        });
    };

    const updateWidget = () => {
        const now = new Date();
        const nextPrayer = getNextPrayer(now);

        if (!nextPrayer) {
            if (nameEl) nameEl.textContent = translations.allCompleted || 'All prayers completed';
            if (timeEl) timeEl.textContent = translations.noUpcoming || 'No upcoming prayer timing is available yet.';
            if (countdownLabelEl) countdownLabelEl.textContent = translations.scheduleCompleted || 'Prayer schedule completed';
            if (countdownEl) countdownEl.textContent = translations.futureUpdate || 'The next update appears when a future prayer schedule is available.';
            if (digitalEl) digitalEl.textContent = '00:00:00';
            if (progressEl) progressEl.style.width = '100%';
            return;
        }

        const diff = Math.max(nextPrayer.prayerTime.getTime() - now.getTime(), 0);
        const hours = Math.floor(diff / 1000 / 60 / 60);
        const minutes = Math.floor((diff / 1000 / 60) % 60);
        const seconds = Math.floor((diff / 1000) % 60);
        const totalSeconds = Math.max(Math.floor(diff / 1000), 0);
        const daySeconds = 24 * 60 * 60;
        const progress = Math.min(100, Math.max(8, (totalSeconds / daySeconds) * 100));

        if (nameEl) nameEl.textContent = nextPrayer.name;
        if (timeEl) timeEl.textContent = `${formatPrayerDate(nextPrayer.prayerDate)} ${translations.atLabel || 'at'} ${String(nextPrayer.time).slice(0, 5)}`;
        if (countdownLabelEl) countdownLabelEl.textContent = `${nextPrayer.name} ${translations.beginsIn || 'begins in'}`;
        if (countdownEl) countdownEl.textContent = `${formatPrayerDate(nextPrayer.prayerDate)} ${translations.atLabel || 'at'} ${String(nextPrayer.time).slice(0, 5)}`;
        if (digitalEl) {
            digitalEl.textContent = `${String(hours).padStart(2, '0')}:${String(minutes).padStart(2, '0')}:${String(seconds).padStart(2, '0')}`;
        }
        if (progressEl) {
            progressEl.style.width = `${progress}%`;
        }
    };

    updateLiveClock();
    updateWidget();
    window.setInterval(updateLiveClock, 1000);
    window.setInterval(updateWidget, 1000);
}

if (!prayerWidget) {
    updateLiveClock();
    window.setInterval(updateLiveClock, 1000);
}

document.querySelectorAll('[data-share-messenger]').forEach((button) => {
    button.addEventListener('click', async () => {
        const shareGroup = button.closest('[data-share-group]');

        if (!shareGroup) {
            return;
        }

        const shareText = shareGroup.dataset.shareText || '';
        const shareUrl = shareGroup.dataset.shareUrl || window.location.href;
        const sharePayload = {
            title: shareText,
            text: shareText,
            url: shareUrl,
        };

        if (navigator.share) {
            try {
                await navigator.share(sharePayload);
                return;
            } catch (error) {
                // Continue to fallbacks when the user cancels or the API is unavailable.
            }
        }

        try {
            if (navigator.clipboard?.writeText) {
                await navigator.clipboard.writeText(`${shareText} ${shareUrl}`.trim());
            }
        } catch (error) {
            // Ignore clipboard failures and continue to the Messenger fallback.
        }

        const messengerUrl = /Android|iPhone|iPad|iPod/i.test(navigator.userAgent)
            ? `fb-messenger://share/?link=${encodeURIComponent(shareUrl)}`
            : 'https://www.facebook.com/messages/';

        window.open(messengerUrl, '_blank', 'noopener,noreferrer');
    });
});

document.querySelectorAll('[data-share-copy]').forEach((button) => {
    button.addEventListener('click', async () => {
        const shareGroup = button.closest('[data-share-group]');

        if (!shareGroup) {
            return;
        }

        const copyText = shareGroup.dataset.copyText || `${shareGroup.dataset.shareText || ''} ${shareGroup.dataset.shareUrl || window.location.href}`.trim();
        const originalTitle = button.getAttribute('title') || 'Copy full content';
        const originalLabel = button.getAttribute('aria-label') || 'Copy full content';

        try {
            if (navigator.clipboard?.writeText) {
                await navigator.clipboard.writeText(copyText);
            } else {
                const textarea = document.createElement('textarea');
                textarea.value = copyText;
                textarea.setAttribute('readonly', '');
                textarea.style.position = 'absolute';
                textarea.style.left = '-9999px';
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand('copy');
                document.body.removeChild(textarea);
            }

            button.classList.add('is-copied');
            button.setAttribute('title', 'Copied');
            button.setAttribute('aria-label', 'Copied');

            window.setTimeout(() => {
                button.classList.remove('is-copied');
                button.setAttribute('title', originalTitle);
                button.setAttribute('aria-label', originalLabel);
            }, 1400);
        } catch (error) {
            button.setAttribute('title', 'Copy failed');
            window.setTimeout(() => {
                button.setAttribute('title', originalTitle);
            }, 1400);
        }
    });
});

const mobileMenuToggle = document.querySelector('[data-mobile-menu-toggle]');
const mobileMenu = document.querySelector('[data-mobile-menu]');
const mobileMenuBackdrop = document.querySelector('[data-mobile-menu-backdrop]');

if (mobileMenuToggle && mobileMenu) {
    const closeMobileMenu = () => {
        mobileMenu.classList.remove('is-open');
        mobileMenuBackdrop?.classList.remove('is-open');
        mobileMenuToggle.classList.remove('is-open');
        mobileMenuToggle.setAttribute('aria-expanded', 'false');
        mobileMenuToggle.setAttribute('aria-label', 'Open navigation menu');

        window.setTimeout(() => {
            if (!mobileMenu.classList.contains('is-open')) {
                mobileMenu.hidden = true;
            }

            if (mobileMenuBackdrop && !mobileMenu.classList.contains('is-open')) {
                mobileMenuBackdrop.hidden = true;
            }
        }, 220);
    };

    const openMobileMenu = () => {
        mobileMenu.hidden = false;
        if (mobileMenuBackdrop) {
            mobileMenuBackdrop.hidden = false;
        }

        window.requestAnimationFrame(() => {
            mobileMenu.classList.add('is-open');
            mobileMenuBackdrop?.classList.add('is-open');
            mobileMenuToggle.classList.add('is-open');
            mobileMenuToggle.setAttribute('aria-expanded', 'true');
            mobileMenuToggle.setAttribute('aria-label', 'Close navigation menu');
        });
    };

    mobileMenuToggle.addEventListener('click', () => {
        if (mobileMenu.classList.contains('is-open')) {
            closeMobileMenu();
            return;
        }

        openMobileMenu();
    });

    mobileMenu.querySelectorAll('a').forEach((link) => {
        link.addEventListener('click', closeMobileMenu);
    });

    mobileMenuBackdrop?.addEventListener('click', closeMobileMenu);

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && mobileMenu.classList.contains('is-open')) {
            closeMobileMenu();
        }
    });

    window.addEventListener('resize', () => {
        if (window.innerWidth >= 768) {
            closeMobileMenu();
        }
    });
}
