<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pembayaran — Moods Station</title>
    <style>
        :root {
            --brand: #054c46;
            --brand-dark: #033833;
            --bg-outer: #3d3e3c;
            --surface: #ffffff;
            --surface-soft: #f2f3f4;
            --border: #dfe2e5;
            --text: #141615;
            --muted: #6e7370;
        }

        *, *::before, *::after {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            min-height: 100vh;
            background: var(--bg-outer);
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, sans-serif;
            color: var(--text);
            display: flex;
            justify-content: center;
        }

        .phone-shell {
            width: 100%;
            max-width: 430px;
            min-height: 100vh;
            background: var(--surface);
            padding: 20px 18px 28px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            box-shadow: 0 18px 40px rgba(0, 0, 0, 0.28);
        }

        .header {
            display: flex;
            align-items: center;
            gap: 14px;
            margin-bottom: 18px;
        }

        .back-btn {
            text-decoration: none;
            color: var(--text);
            font-size: 20px;
            line-height: 1;
            padding: 4px 6px;
            border-radius: 8px;
        }

        .header-title {
            flex: 1;
            text-align: center;
            margin: 0;
            margin-right: 26px;
            font-size: 16px;
            font-weight: 700;
        }

        .segmented {
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: var(--surface-soft);
            border-radius: 10px;
            padding: 4px;
            margin-bottom: 18px;
        }

        .segmented.segmented-three {
            grid-template-columns: 1fr 1fr 1fr;
        }

        .segmented label {
            position: relative;
            cursor: pointer;
            text-align: center;
            padding: 9px 10px;
            border-radius: 8px;
            font-size: 13px;
            font-weight: 600;
            color: var(--muted);
            transition: all 0.2s ease;
        }

        .segmented input[type="radio"] {
            position: absolute;
            opacity: 0;
            pointer-events: none;
        }

        .segmented label.active {
            background: var(--brand);
            color: #ffffff;
        }

        .section-title {
            font-size: 13.5px;
            font-weight: 700;
            margin: 0 0 8px;
            color: var(--text);
        }

        .address-box {
            margin-bottom: 18px;
        }

        .address-heading {
            font-size: 13px;
            font-weight: 700;
            margin: 0 0 3px;
        }

        .address-detail {
            font-size: 12px;
            line-height: 1.45;
            color: var(--muted);
            margin: 0 0 10px;
        }

        .outline-btn {
            width: 100%;
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 12.5px;
            font-weight: 600;
            color: var(--text);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }

        .edit-panel {
            display: none;
            margin-top: 10px;
            padding: 10px;
            border: 1px solid var(--border);
            border-radius: 10px;
            background: #fafbfa;
        }

        .edit-panel.open {
            display: block;
        }

        .field-group {
            margin-bottom: 10px;
        }

        .field-group label {
            display: block;
            font-size: 11.5px;
            font-weight: 600;
            color: var(--muted);
            margin-bottom: 4px;
        }

        .field-group input,
        .field-group textarea,
        .field-group select {
            width: 100%;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 8px 10px;
            font-size: 12.5px;
            font-family: inherit;
            color: var(--text);
            background: #ffffff;
        }

        .item-list {
            border-top: 1px solid #eceeed;
            margin-bottom: 16px;
        }

        .order-item {
            display: flex;
            gap: 12px;
            padding: 14px 0;
            border-bottom: 1px solid #eceeed;
            align-items: flex-start;
        }

        .item-thumb {
            width: 68px;
            height: 68px;
            border-radius: 10px;
            object-fit: cover;
            background: var(--surface-soft);
            flex-shrink: 0;
        }

        .item-body {
            flex: 1;
            min-width: 0;
        }

        .item-top {
            display: flex;
            justify-content: space-between;
            align-items: flex-start;
            gap: 8px;
        }

        .item-name {
            font-size: 13.5px;
            font-weight: 700;
            margin: 0;
        }

        .item-variant {
            font-size: 12px;
            color: var(--muted);
            margin: 2px 0 6px;
        }

        .item-price {
            font-size: 13px;
            font-weight: 700;
            margin: 0 0 8px;
        }

        .qty-control {
            display: inline-flex;
            align-items: center;
            gap: 8px;
            flex-shrink: 0;
        }

        .qty-btn {
            width: 24px;
            height: 24px;
            border-radius: 50%;
            border: 1px solid #c8cecb;
            background: #ffffff;
            color: var(--text);
            font-size: 14px;
            line-height: 1;
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .qty-value {
            font-size: 13px;
            font-weight: 600;
            min-width: 14px;
            text-align: center;
        }

        .note-trigger {
            background: #ffffff;
            border: 1px solid var(--border);
            border-radius: 8px;
            padding: 5px 10px;
            font-size: 11.5px;
            color: var(--muted);
            cursor: pointer;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .note-input-wrap {
            display: none;
            margin-top: 8px;
        }

        .note-input-wrap.open {
            display: block;
        }

        .note-input-wrap input {
            width: 100%;
            margin-top: 6px;
            padding: 6px 8px;
            border: 1px solid var(--border);
            border-radius: 7px;
            font-size: 12px;
        }

        .payment-select-box {
            position: relative;
            margin-bottom: 18px;
        }

        .payment-select {
            width: 100%;
            height: 54px;