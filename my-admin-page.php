<?php

ob_start();

/**
 * Plugin Name: My Admin Page
 * Description: Ce plugin permet de générer des formulaires de réservation compatibles avec ceux du plugin WP Booking Calendar.
 * Version: 1.1.0
 * Author: JK AGENCY
 */

// Sécurité - Empêche l'accès direct au fichier
if (! defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Hook pour ajouter une nouvelle page au menu d'administration
add_action('admin_menu', 'cap_add_admin_page');

function cap_add_admin_page()
{
    add_menu_page(
        'TBM Formulaire',
        'TBM Form Generator',
        'manage_options',
        'custom-admin-page',
        'cap_admin_page_content',
        'dashicons-admin-generic',
        110
    );
}

function cap_admin_page_content()
{
?>
<style>
        /* Reset and base styles */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: "Poppins", "Segoe UI", sans-serif;
        }

        body {
            background-color: #f0f2f5;
            color: #1a1a1a;
            line-height: 1.5;
        }

        .container {
            max-width: 1000px;
            margin: 1.5rem auto;
            padding: 1.5rem;
            background-color: white;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
        }

        h1 {
            color: #1a1a1a;
            text-align: left;
            margin-bottom: 1.5rem;
            font-size: 2rem;
            padding-left: 2rem;
            font-weight: 600;
            letter-spacing: -0.3px;
        }

        h2 {
            color: #2c3e50;
            margin: 1.5rem 0 1rem;
            font-size: 1.5rem;
            font-weight: 600;
            letter-spacing: -0.2px;
        }

        /* Preset buttons styling */
        .preset-buttons {
            flex-wrap: wrap;
            gap: 0.8rem;
            margin-bottom: 0.5rem;
            padding: 0 1.8rem;
        }

        .preset-buttons button {
            padding: 0.6rem 1.2rem;
            border: none;
            border-radius: 8px;
            background-color: #6366f1;
            color: white;
            font-weight: 500;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(99, 102, 241, 0.2);
        }

        .preset-buttons button:hover {
            background-color: #4f46e5;
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(99, 102, 241, 0.3);
        }

        /* Form styling */
        #formType {
            background-color: #f8fafc;
            padding: 1.5rem;
            border-radius: 12px;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.05);
        }

        .block {
            background-color: white;
            padding: 1.2rem;
            border-radius: 8px;
            margin-bottom: 1rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.04);
            border: 1px solid #e5e7eb;
            transition: transform 0.2s ease;
            position: relative;
            cursor: move;
        }

        .block:hover {
            transform: translateY(-1px);
        }

        /* Drag and drop styles */
        .block.dragging {
            opacity: 0.5;
            transform: rotate(5deg);
            z-index: 1000;
        }

        .block.drag-over {
            border-top: 3px solid #6366f1;
            transform: translateY(2px);
        }

        .drag-handle {
            position: absolute;
            top: 1rem;
            right: 1rem;
            width: 20px;
            height: 20px;
            cursor: grab;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            opacity: 0.6;
            transition: opacity 0.2s ease;
        }

        .drag-handle:hover {
            opacity: 1;
        }

        .drag-handle:active {
            cursor: grabbing;
        }

        .drag-handle::before,
        .drag-handle::after {
            content: '';
            width: 4px;
            height: 4px;
            background-color: #6b7280;
            border-radius: 50%;
            margin: 1px 0;
        }

        .drag-handle span {
            width: 4px;
            height: 4px;
            background-color: #6b7280;
            border-radius: 50%;
            margin: 1px 0;
        }

        /* Indicateur de zone de drop */
        .drop-indicator {
            height: 3px;
            background-color: #6366f1;
            margin: 0.5rem 0;
            border-radius: 2px;
            opacity: 0;
            transition: opacity 0.2s ease;
        }

        .drop-indicator.active {
            opacity: 1;
        }

        .inputs {
            margin-bottom: 1rem;
        }

        label {
            display: block;
            margin-bottom: 0.5rem;
            color: #374151;
            font-weight: 500;
            font-size: 0.9rem;
        }

        .formType input[type="text"],
        .formType input[type="email"],
        .formType select,
        .formType textarea {
            width: 100% !important;
            padding: 0.6rem !important;
            border: 1px solid #e5e7eb !important;
            border-radius: 6px !important;
            font-size: 0.9rem !important;
            transition: all 0.3s ease !important;
            background-color: #f9fafb !important;
        }

        .formType input[type="text"]:focus,
        .formType input[type="email"]:focus,
        .formType select:focus,
        .formType textarea:focus {
            outline: none !important;
            border-color: #6366f1 !important;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1) !important;
            background-color: white !important;
        }

        /* Radio and checkbox styling */
        .formType .input-radio {
            display: flex !important;
            gap: 1rem !important;
            align-items: center !important;
            margin: 0.8rem 0 !important;
        }

        .formType .input-radio label {
            margin-bottom: 0 !important;
            cursor: pointer !important;
            font-size: 0.9rem !important;
        }

        /* Option block styling */
        .formType .option-block {
            margin: 1rem 0 !important;
        }

        .formType .option-item {
            display: flex !important;
            gap: 0.8rem !important;
            margin-bottom: 0.8rem !important;
            align-items: center !important;
        }

        /* Button styling */
        button {
            padding: 0.6rem 1.2rem;
            border: none;
            border-radius: 6px;
            font-weight: 500;
            font-size: 0.9rem;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        #addBlock {
            background-color: #10b981;
            color: white;
            margin-right: 1rem;
        }

        #addBlock:hover {
            background-color: #059669;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(16, 185, 129, 0.2);
        }

        #generate {
            background-color: #6366f1;
            color: white;
        }

        #generate:hover {
            background-color: #4f46e5;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(99, 102, 241, 0.2);
        }

        .remove-block {
            background-color: #ef4444;
            color: white;
            margin-top: 1rem;
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
        }

        .remove-block:hover {
            background-color: #dc2626;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(239, 68, 68, 0.2);
        }

        .addOption {
            background-color: #6366f1;
            color: white;
            padding: 0.5rem 1rem;
            font-size: 0.85rem;
        }

        .addOption:hover {
            background-color: #4f46e5;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(99, 102, 241, 0.2);
        }

        .removeOption {
            background-color: #ef4444;
            color: white;
            padding: 0.4rem 0.8rem;
            font-size: 0.8rem;
        }

        .removeOption:hover {
            background-color: #dc2626;
            transform: translateY(-1px);
            box-shadow: 0 4px 8px rgba(239, 68, 68, 0.2);
        }

        /* Code container styling */
        .code-container {
            background-color: #1e293b;
            padding: 1.2rem;
            border-radius: 8px;
            margin-bottom: 1.5rem;
            position: relative;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }

        pre {
            color: #e2e8f0;
            font-family: "Fira Code", "Courier New", monospace;
            white-space: pre-wrap;
            word-wrap: break-word;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            line-height: 1.5;
        }

        .copy-btn {
            position: absolute;
            top: 1rem;
            right: 1rem;
            background-color: #475569;
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            font-size: 0.85rem;
            font-weight: 500;
        }

        .copy-btn:hover {
            background-color: #334155;
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.2);
        }

        /* Multiple select styling */
        .formType .multiple-select {
            width: 100%;
            padding: 0.6rem;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            background-color: #f9fafb;
            font-size: 0.9rem;
        }

        .formType .multiple-select:focus {
            border-color: #6366f1;
            box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.1);
            background-color: white;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .container {
                margin: 1rem;
                padding: 1rem;
            }

            h1 {
                font-size: 1.8rem;
                margin-bottom: 1.5rem;
            }

            h2 {
                font-size: 1.4rem;
            }

            .preset-buttons {
                flex-direction: column;
            }

            .preset-buttons button {
                width: 100%;
                font-size: 0.9rem;
            }

            .option-item {
                flex-direction: column;
                align-items: stretch;
            }

            button {
                padding: 0.6rem 1.2rem;
                font-size: 0.9rem;
            }
        }

        /* Toast Notification Styles */
        .toast-container {
            position: fixed;
            bottom: 20px;
            right: 20px;
            z-index: 1000;
        }

        .toast {
            background-color: #4caf50;
            color: white;
            padding: 12px 24px;
            border-radius: 4px;
            margin-top: 10px;
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2);
            display: flex;
            align-items: center;
            justify-content: space-between;
            min-width: 250px;
            max-width: 350px;
            animation: slideIn 0.3s ease-in-out;
        }

        .toast.success {
            background-color: #4caf50;
        }

        .toast.error {
            background-color: #f44336;
        }

        .toast.info {
            background-color: #2196f3;
        }

        .toast-close {
            background-color: transparent;
            border: none;
            color: white;
            outline: none;
            cursor: pointer;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }

            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOut {
            from {
                transform: translateX(0);
                opacity: 1;
            }

            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }

        .toast.hide {
            animation: slideOut 0.3s ease-in-out forwards;
        }
    </style>
        <div class="container">
        <h1>Choix du Type de Formulaire</h1>
        <div class="preset-buttons">
            <button type="button" id="preset1">Standard</button>
            <button type="button" id="preset2">Activités</button>
            <button type="button" id="preset3">Restaurants</button>
            <button type="button" id="preset4">Agafay</button>
            <button type="button" id="preset5">Excursions</button>
            <button type="button" id="preset6">Piscines</button>
            <button type="button" id="preset7">Spa</button>
            <button type="button" id="preset8">Hébergement</button>
        </div>
    </div>
    <form id="formType" class="formType">
        <div id="blocksContainer"></div>
        <p style="color: #6b7280; font-size: 0.85rem; margin-bottom: 1rem; font-style: italic;">
            💡 Astuce : Utilisez les poignées (⋮⋮⋮) pour réorganiser l'ordre des champs par glisser-déposer
        </p>
        <button type="button" id="addBlock">Ajouter un Bloc</button>
        <button type="button" id="generate">Générer</button>
    </form>
    <!-- Div pour afficher le code généré -->
    <h2>Code pour le site</h2>
    <div class="code-container">
        <pre id="generatedCode"></pre>
        <button class="copy-btn" id="copy-code-btn">Copier le code</button>
    </div>

    <h2>Code pour l'email</h2>
    <div class="code-container">
        <pre id="generatedCodeEmail"></pre>
        <button class="copy-btn" id="copy-codeMail-btn">Copier le code</button>
    </div>
    </div>

    <!-- Add toast container -->
    <div class="toast-container" id="toastContainer"></div>


    <script>
        document.addEventListener("DOMContentLoaded", function() {
            const blocksContainer = document.getElementById("blocksContainer");
            const addBlockBtn = document.getElementById("addBlock");
            const generateBtn = document.getElementById("generate");
            const generatedCode = document.getElementById("generatedCode");
            const generatedCodeEmail =
                document.getElementById("generatedCodeEmail");
            const copyCodeBtn = document.getElementById("copy-code-btn");
            const copyCodeMailBtn = document.getElementById("copy-codeMail-btn");
            const preset1Btn = document.getElementById("preset1");
            const preset2Btn = document.getElementById("preset2");
            const preset3Btn = document.getElementById("preset3");
            const preset4Btn = document.getElementById("preset4");
            const preset5Btn = document.getElementById("preset5");
            const preset6Btn = document.getElementById("preset6");
            const preset7Btn = document.getElementById("preset7");
            const preset8Btn = document.getElementById("preset8");
            let blocksArray = [];

            // Function to add a new block
            function addBlock(
                labelname = "",
                typefield = "text",
                required = false,
                options = []
            ) {
                const blockIndex = blocksArray.length;

                blocksArray.push({
                    labelname: labelname,
                    typefield: typefield,
                    options: options,
                    required: required,
                });

                const block = document.createElement("div");
                block.classList.add("block");
                block.dataset.index = blockIndex;

                block.innerHTML = `
            <div class="drag-handle" draggable="true">
                ⋮⋮⋮
            </div>
            <div class="inputs">
                <label for="fieldName${blockIndex}">Nom du champ:</label>
                <input type="text" class="fieldName" name="fieldName" data-index="${blockIndex}" value="${labelname}">
            </div>
            <div>
                <label for="fieldType${blockIndex}">Type de champ:</label>
                <select class="fieldType" name="fieldType" data-index="${blockIndex}">
                    <option value="text" ${
                      typefield === "text" ? "selected" : ""
                    }>Texte</option>
                    <option value="email" ${
                      typefield === "email" ? "selected" : ""
                    }>Email</option>
                    <option value="textarea" ${
                      typefield === "textarea" ? "selected" : ""
                    }>Zone de texte</option>
                    <option value="select" ${
                      typefield === "select" ? "selected" : ""
                    }>Liste déroulante</option>
                    <option value="checkbox" ${
                      typefield === "checkbox" ? "selected" : ""
                    }>Cases à cocher</option>
                    <option value="radio" ${
                      typefield === "radio" ? "selected" : ""
                    }>Boutons radio</option>
                    <option value="rangetime" ${
                      typefield === "rangetime" ? "selected" : ""
                    }>Plage horaire</option>
                    <option value="phone" ${
                      typefield === "phone" ? "selected" : ""
                    }>Téléphone</option>
                </select>
            </div>
            <div class="option-block" data-index="${blockIndex}" ${
            typefield === "select" ||
            typefield === "checkbox" ||
            typefield === "radio"
              ? 'style="display:block;"'
              : ""
          }>
                ${options
                  .map(
                    (option, index) => `
                    <div class="option-item">
                        <input type="text" class="option-input" placeholder="Option" value="${option}" data-block-index="${blockIndex}" data-option-index="${index}">
                        <button type="button" class="removeOption" data-block-index="${blockIndex}" data-option-index="${index}">Supprimer</button>
                    </div>`
                  )
                  .join("")}
            </div>
            <div>
                <button type="button" class="addOption" data-index="${blockIndex}" style="${
            typefield === "select" ||
            typefield === "checkbox" ||
            typefield === "radio"
              ? "display:block;"
              : "display:none;"
          }">Ajouter une option</button>
            </div>
            <div>
                <select class="multiple-select" data-index="${blockIndex}" style="${
            typefield === "rangetime" ? "display:block;" : "display:none;"
          }" multiple>
                    <option value="10:00 - 11:00">10:00 - 11:00</option>
                    <option value="11:00 - 12:00">11:00 - 12:00</option>
                    <option value="12:00 - 13:00">12:00 - 13:00</option>
                    <option value="13:00 - 14:00">13:00 - 14:00</option>
                    <option value="14:00 - 15:00">14:00 - 15:00</option>
                    <option value="15:00 - 16:00">15:00 - 16:00</option>
                    <option value="16:00 - 17:00">16:00 - 17:00</option>
                    <option value="17:00 - 18:00">17:00 - 18:00</option>
                    <option value="18:00 - 19:00">18:00 - 19:00</option>
                    <option value="19:00 - 20:00">19:00 - 20:00</option>
                </select>
            </div>
            <div class="block-req">
                <label>Obligatoire:</label>
                <div class="input-radio">
                    <input type="radio" class="requiredYes" name="required${blockIndex}" value="yes" data-index="${blockIndex}" ${
            required ? "checked" : ""
          }>
                    <label for="requiredYes">Oui</label>
                    <input type="radio" class="requiredNo" name="required${blockIndex}" value="no" data-index="${blockIndex}" ${
            !required ? "checked" : ""
          }>
                    <label for="requiredNo">Non</label>
                </div>
            </div>
            <div>
                <button type="button" class="remove-block" data-index="${blockIndex}">Supprimer le bloc</button>
            </div>
        `;

                blocksContainer.appendChild(block);

                // Add drag and drop event listeners
                setupDragAndDrop(block);

                // Synchronize options with input fields
                syncOptionsWithInputs(block, blockIndex, options);

                // Add event listener for the field name input
                const fieldNameInput = block.querySelector(".fieldName");
                fieldNameInput.addEventListener("input", function() {
                    const value = this.value;
                    const blockIndex = this.dataset.index;

                    // Check if this is the "Nombre d'adultes" field
                    if (value === "Nombre d'enfants") {
                        // Check if children field already exists
                        const existingChildrenField = blocksContainer.querySelector(
                            '.block[data-children-field="true"]'
                        );
                        if (!existingChildrenField) {
                            // Add the children field after this block
                            const childrenBlock = document.createElement("div");
                            childrenBlock.classList.add("block");
                            childrenBlock.dataset.index = blocksArray.length;
                            childrenBlock.dataset.childrenField = "true";

                            blocksArray.push({
                                labelname: "Age des enfants",
                                typefield: "text",
                                options: [],
                                required: false,
                            });

                            childrenBlock.innerHTML = `
                  <div class="drag-handle" draggable="true">
                      ⋮⋮⋮
                  </div>
                  <div class="inputs">
                      <label for="fieldName${
                        blocksArray.length - 1
                      }">Nom du champ:</label>
                      <input type="text" class="fieldName" name="fieldName" data-index="${
                        blocksArray.length - 1
                      }" value="Age des enfants" readonly>
                  </div>
                  <div>
                      <label for="fieldType${
                        blocksArray.length - 1
                      }">Type de champ:</label>
                      <select class="fieldType" name="fieldType" data-index="${
                        blocksArray.length - 1
                      }" disabled>
                          <option value="text" selected>Texte</option>
                      </select>
                  </div>
                  <div class="block-req">
                      <label>Obligatoire:</label>
                      <div class="input-radio">
                          <input type="radio" class="requiredYes" name="required${
                            blocksArray.length - 1
                          }" value="yes" data-index="${
                  blocksArray.length - 1
                }" checked>
                          <label for="requiredYes">Oui</label>
                          <input type="radio" class="requiredNo" name="required${
                            blocksArray.length - 1
                          }" value="no" data-index="${blocksArray.length - 1}">
                          <label for="requiredNo">Non</label>
                      </div>
                  </div>
                  <div>
                      <button type="button" class="remove-block" data-index="${
                        blocksArray.length - 1
                      }">Supprimer le bloc</button>
                  </div>
                `;

                            block.parentNode.insertBefore(childrenBlock, block.nextSibling);
                            setupDragAndDrop(childrenBlock);
                            syncOptionsWithInputs(childrenBlock, blocksArray.length - 1, []);
                        }
                    } else {
                        // If the field name is changed from "Nombre d'enfants", remove the children field
                        const childrenField = blocksContainer.querySelector(
                            '.block[data-children-field="true"]'
                        );
                        if (childrenField) {
                            const childrenIndex = childrenField.dataset.index;
                            blocksArray.splice(childrenIndex, 1);
                            childrenField.remove();
                            updateBlocksIndexes();
                        }
                    }
                });
            }

            // Function to synchronize options with input fields
            function syncOptionsWithInputs(block, blockIndex, options) {
                const optionInputs = block.querySelectorAll('.option-input');
                optionInputs.forEach((input, index) => {
                    if (options[index]) {
                        input.value = options[index];
                    }
                });
            }

            // Drag and drop functions
            function setupDragAndDrop(block) {
                const dragHandle = block.querySelector('.drag-handle');
                
                dragHandle.addEventListener('dragstart', handleDragStart);
                block.addEventListener('dragover', handleDragOver);
                block.addEventListener('drop', handleDrop);
                block.addEventListener('dragenter', handleDragEnter);
                block.addEventListener('dragleave', handleDragLeave);
                block.addEventListener('dragend', handleDragEnd);
            }

            let draggedElement = null;

            function handleDragStart(e) {
                draggedElement = this.closest('.block');
                draggedElement.classList.add('dragging');
                e.dataTransfer.effectAllowed = 'move';
                e.dataTransfer.setData('text/html', draggedElement.outerHTML);
            }

            function handleDragOver(e) {
                if (e.preventDefault) {
                    e.preventDefault();
                }
                e.dataTransfer.dropEffect = 'move';
                return false;
            }

            function handleDragEnter(e) {
                if (this !== draggedElement) {
                    this.classList.add('drag-over');
                }
            }

            function handleDragLeave(e) {
                this.classList.remove('drag-over');
            }

            function handleDrop(e) {
                if (e.stopPropagation) {
                    e.stopPropagation();
                }

                if (draggedElement !== this) {
                    const draggedIndex = parseInt(draggedElement.dataset.index);
                    const targetIndex = parseInt(this.dataset.index);
                    
                    // Réorganiser le tableau blocksArray
                    const draggedBlock = blocksArray[draggedIndex];
                    blocksArray.splice(draggedIndex, 1);
                    blocksArray.splice(targetIndex, 0, draggedBlock);
                    
                    // Réorganiser les éléments DOM
                    if (draggedIndex < targetIndex) {
                        this.parentNode.insertBefore(draggedElement, this.nextSibling);
                    } else {
                        this.parentNode.insertBefore(draggedElement, this);
                    }
                    
                    // Mettre à jour les index
                    updateBlocksIndexes();
                }

                this.classList.remove('drag-over');
                return false;
            }

            function handleDragEnd(e) {
                this.classList.remove('dragging');
                // Nettoyer toutes les classes drag-over
                const blocks = blocksContainer.querySelectorAll('.block');
                blocks.forEach(block => {
                    block.classList.remove('drag-over');
                });
            }

            // Function to add preset blocks
            function addPresetBlocks(preset) {
                blocksArray = []; // Clear current blocks
                blocksContainer.innerHTML = ""; // Clear current blocks from DOM

                if (preset === "TOUTES_LES_PRESTATIONS") {
                    addBlock("Nom", "text", true);
                    addBlock("Prénom", "text", true);
                    addBlock("Téléphone", "text", true);
                    addBlock("Email", "email", true);
                    addBlock("Nombre d'adultes", "text", true);
                    addBlock("Nombre d'enfants", "text", true);

                    addBlock("Transport", "radio", false, ["Oui", "Non"]);
                    addBlock("Adresse de transport", "text", false);
                    addBlock("Commentaires", "textarea", false);
                } else if (preset === "ACTIVITES") {
                    addBlock("Nom", "text", true);
                    addBlock("Prénom", "text", true);
                    addBlock("Téléphone", "text", true);
                    addBlock("Email", "email", true);
                    addBlock("Nombre d'adultes", "text", true);
                    addBlock("Nombre d'enfants", "text", true);
                    addBlock("Transport", "radio", false, ["Oui", "Non"]);
                    addBlock("Adresse de transport", "text", false);
                    addBlock("Commentaires", "textarea", false);
                    addBlock("Choix de l'heure", "rangetime", false, [
                        "10:00 - 11:00",
                        "11:00 - 12:00",
                        "12:00 - 13:00",
                        "13:00 - 14:00",
                        "14:00 - 15:00",
                        "15:00 - 16:00",
                        "16:00 - 17:00",
                        "17:00 - 18:00",
                        "18:00 - 19:00",
                        "19:00 - 20:00",
                    ]);
                } else if (preset === "RESTAURANTS") {
                    addBlock("Nom", "text", true);
                    addBlock("Prénom", "text", true);
                    addBlock("Téléphone", "text", true);
                    addBlock("Email", "email", true);
                    addBlock("Nombre d'adultes", "text", true);
                    addBlock("Nombre d'enfants", "text", true);
                    addBlock("Transport", "radio", false, ["Oui", "Non"]);
                    addBlock("Adresse de transport", "text", false);
                    addBlock("Commentaires", "textarea", false);
                    addBlock("Choix de l'heure", "rangetime", false, [
                        "10:00 - 11:00",
                        "11:00 - 12:00",
                        "12:00 - 13:00",
                        "13:00 - 14:00",
                        "14:00 - 15:00",
                        "15:00 - 16:00",
                        "16:00 - 17:00",
                        "17:00 - 18:00",
                        "18:00 - 19:00",
                        "19:00 - 20:00",
                    ]);
                    addBlock("Choix du service", "select", true, ["1er", "2ème"]);
                } else if (preset === "AGAFAY") {
                    addBlock("Nom", "text", true);
                    addBlock("Prénom", "text", true);
                    addBlock("Téléphone", "text", true);
                    addBlock("Email", "email", true);
                    addBlock("Nombre d'adultes", "text", true);
                    addBlock("Nombre d'enfants", "text", true);
                    addBlock("Transport", "radio", false, ["Oui", "Non"]);
                    addBlock("Adresse de transport", "text", false);
                    addBlock("Commentaires", "textarea", false);
                    addBlock("Choix de formule", "select", true);
                } else if (preset === "EXCURSIONS") {
                    addBlock("Nom", "text", true);
                    addBlock("Prénom", "text", true);
                    addBlock("Téléphone", "text", true);
                    addBlock("Email", "email", true);
                    addBlock("Nombre d'adultes", "text", true);
                    addBlock("Nombre d'enfants", "text", true);

                    addBlock("Transport", "radio", false, ["Oui", "Non"]);
                    addBlock("Adresse de transport", "text", false);
                    addBlock("Commentaires", "textarea", false);
                    addBlock("Choix du programme", "select", true);
                } else if (preset === "PISCINES") {
                    addBlock("Nom", "text", true);
                    addBlock("Prénom", "text", true);
                    addBlock("Téléphone", "text", true);
                    addBlock("Email", "email", true);
                    addBlock("Nombre d'adultes", "text", true);
                    addBlock("Nombre d'enfants", "text", true);

                    addBlock("Transport", "radio", false, ["Oui", "Non"]);
                    addBlock("Adresse de transport", "text", false);
                    addBlock("Commentaires", "textarea", false);
                    addBlock("Choix de formule", "select", true);
                } else if (preset === "SPA") {
                    addBlock("Nom", "text", true);
                    addBlock("Prénom", "text", true);
                    addBlock("Téléphone", "text", true);
                    addBlock("Email", "email", true);
                    addBlock("Nombre d'adultes", "text", true);
                    addBlock("Nombre d'enfants", "text", true);

                    addBlock("Transport", "radio", false, ["Oui", "Non"]);
                    addBlock("Adresse de transport", "text", false);
                    addBlock("Commentaires", "textarea", false);
                    addBlock("Choix de prestation", "select", true);
                    addBlock("Choix de l'heure de réservation", "rangetime", false, [
                        "10:00 - 11:00",
                        "11:00 - 12:00",
                        "12:00 - 13:00",
                        "13:00 - 14:00",
                        "14:00 - 15:00",
                        "15:00 - 16:00",
                        "16:00 - 17:00",
                        "17:00 - 18:00",
                        "18:00 - 19:00",
                        "19:00 - 20:00",
                    ]);
                } else if (preset === "HEBERGEMENT") {
                    addBlock("Nom", "text", true);
                    addBlock("Prénom", "text", true);
                    addBlock("Téléphone", "text", true);
                    addBlock("Email", "email", true);
                    addBlock("Nombre d'adultes", "text", true);
                    addBlock("Nombre d'enfants", "text", true);
                    addBlock("Transport", "radio", false, ["Oui", "Non"]);
                    addBlock("Adresse de transport", "text", false);
                    addBlock("Commentaires", "textarea", false);
                    addBlock("Nombre de nuits", "text", true);
                    addBlock("Nombre de chambres", "text", true);
                    addBlock("Choix de catégorie", "select", true, [
                        "simple",
                        "double",
                        "triple",
                        "standard",
                        "supérieure",
                    ]);
                    addBlock("Choix du supplément", "select", true, [
                        "demi-pension",
                        "pension complète",
                    ]);
                }
            }
            // Add block button click event
            addBlockBtn.addEventListener("click", function() {
                addBlock("", "text", false);
            });
            // Preset buttons click events
            preset1Btn.addEventListener("click", function() {
                addPresetBlocks("TOUTES_LES_PRESTATIONS");
            });

            preset2Btn.addEventListener("click", function() {
                addPresetBlocks("ACTIVITES");
            });

            preset3Btn.addEventListener("click", function() {
                addPresetBlocks("RESTAURANTS");
            });

            preset4Btn.addEventListener("click", function() {
                addPresetBlocks("AGAFAY");
            });

            // Add more buttons for other presets
            preset5Btn.addEventListener("click", function() {
                addPresetBlocks("EXCURSIONS");
            });

            preset6Btn.addEventListener("click", function() {
                addPresetBlocks("PISCINES");
            });

            preset7Btn.addEventListener("click", function() {
                addPresetBlocks("SPA");
            });

            preset8Btn.addEventListener("click", function() {
                addPresetBlocks("HEBERGEMENT");
            });

            // Generate button click event
            generateBtn.addEventListener("click", function() {
                let shortCodeEmail =
                    '<div style="text-align:left;word-wrap: break-word;">';
                let shortcodes = `<div class="wpbc__form__div">
        <r>
            <c>
                <r>
                    <c>
                        [calendar]
                    </c>
                    <spacer>width:40px;</spacer>
                </r>
            </c>
            <c>`;
                shortcodes += generateShortcodes(blocksArray);
                shortcodes +=
                    '<r> <c>[captcha]</c> </r><r><c>[submit class:fusion-button "Demande de réservation"]</c></r> </c></r></div>';
                shortCodeEmail += generateShortCodesEmail(blocksArray);
                shortCodeEmail += "</div>";
                generatedCode.textContent = shortcodes; // Affiche le code généré dans le div
                generatedCodeEmail.textContent = shortCodeEmail; // Affiche le code généré dans le div
            });

            // Function to show toast notification
            function showToast(message, type = "success") {
                const toastContainer = document.getElementById("toastContainer");
                const toast = document.createElement("div");
                toast.className = `toast ${type}`;
                toast.innerHTML = `
            <span>${message}</span>
            <button onclick="this.parentElement.classList.add('hide'); setTimeout(() => this.parentElement.remove(), 500)" class="toast-close">×</button>
          `;
                toastContainer.appendChild(toast);

                // Auto remove after 3 seconds
                setTimeout(() => {
                    toast.classList.add("hide");
                    setTimeout(() => toast.remove(), 300);
                }, 3000);
            }

            // Update the copy event listeners to use toast
            generatedCode.addEventListener("click", function(event) {
                const textarea = document.createElement("textarea");
                textarea.value = this.textContent.trim();
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand("copy");
                document.body.removeChild(textarea);
                showToast("Le code du site a été copié dans votre presse-papiers");
            });

            generatedCodeEmail.addEventListener("click", function(event) {
                const textarea = document.createElement("textarea");
                textarea.value = this.textContent.trim();
                document.body.appendChild(textarea);
                textarea.select();
                document.execCommand("copy");
                document.body.removeChild(textarea);
                showToast("Le code de l'email a été copié dans votre presse-papiers");
            });

            blocksContainer.addEventListener("change", function(event) {
                if (event.target.classList.contains("multiple-select")) {
                    const blockIndex = event.target.dataset.index;
                    const blockData = blocksArray[blockIndex];
                    const selectedOptions = Array.from(
                        event.target.selectedOptions
                    ).map((option) => option.value);
                    blockData.options = selectedOptions;
                }
            });

            // Function to generate shortcodes from blocksArray
            function generateShortcodes(blocks) {
                return blocks
                    .map((block) => {
                        let shortcode = "";
                        const labelNameSnakeCase = block.labelname
                            .toLowerCase()
                            .replace(/ /g, "_")
                            .normalize("NFD")
                            .replace(/[\u0300-\u036f]/g, "")
                            .replace(/'/g, "_");

                        if (
                            block.typefield === "text" ||
                            block.typefield === "textarea" ||
                            block.typefield === "email"
                        ) {
                            shortcode += `
    <r>
        <c>
            <l>${block.labelname}</l><br />
            [${block.typefield}${
                  block.required ? "*" : ""
                } ${labelNameSnakeCase}]
        </c>
    </r>`;

                            // Add "Age des enfants" field after "Nombre d'enfants"
                            if (block.labelname === "Nombre d'enfants") {
                                shortcode += `
    <r>
        <c>
            <l>Age des enfants</l><br />
            [text* age_des_enfants]
        </c>
    </r>`;
                            }
                        } else if (
                            block.typefield === "select" ||
                            block.typefield === "checkbox" ||
                            block.typefield === "radio"
                        ) {
                            shortcode += `
    <r>
        <c>
            <l>${block.labelname}</l><br />
            [${block.typefield}${
                  block.required ? "*" : ""
                } ${labelNameSnakeCase}`;
                            if (block.options.length > 0) {
                                shortcode +=
                                    " " +
                                    block.options.map((option) => `"${option}"`).join(" ");
                            }
                            shortcode += `]
        </c>
    </r>`;
                        } else if (block.typefield === "rangetime") {
                            shortcode += `
    <r>
        <c>
            <l>${block.labelname}</l><br />
            [select rangetime `;
                            shortcode += block.options
                                .map((option) => `"${option}"`)
                                .join(" ");
                            shortcode += `]
        </c>
     </r>`;
                        } else if (block.typefield === "phone") {
                            shortcode += `
    <r>
        <c>
            <l>${block.labelname}</l><br />
            <r style="flex-flow:row; justify-content:flex-start">
              <r style="max-width:100px; margin-right: 8px;"> [select ${
                labelNameSnakeCase + "_indicatif"
              } "MAR@@+212" "USA@@+1" "PRT@@+351" "CHE@@+41" "NLD@@+31" "BEL@@+32" "ITA@@+39" "GBR@@+44" "DEU@@+49" "ESP@@+34" "FRA@@+33" "Other@@"] </r>
              <r> [${"text"}${
                  block.required ? "*" : ""
                } ${labelNameSnakeCase}]</r>
            </r>
        </c>
    </r>`;
                        }
                        return shortcode;
                    })
                    .join("\n");
            }

            // Function to generate shortcodes for email
            function generateShortCodesEmail(blocks) {
                console.log("--------------->", blocks);

                return blocks
                    .map((block) => {
                        let shortcode = "";
                        const labelNameSnakeCase = block.labelname
                            .toLowerCase()
                            .replace(/ /g, "_")
                            .normalize("NFD")
                            .replace(/[\u0300-\u036f]/g, "")
                            .replace(/'/g, "_");

                        if (block.typefield === "phone") {
                            let country = "";
                            shortcode += `<strong>${block.labelname}</strong>:<span class="fieldvalue">[${labelNameSnakeCase}_indicatif] [${labelNameSnakeCase}]</span><br/>`;
                        } else if (block.typefield === "rangetime") {
                            shortcode += `<strong>${block.labelname}</strong>:<span class="fieldvalue">[rangetime]</span><br/>`;
                        } else if (block.typefield === "radio") {
                            shortcode += `<strong>${block.labelname}</strong>:<span class="fieldvalue">[${labelNameSnakeCase}]</span><br/>`;
                            // If this is the transport radio button, add the address field
                            if (block.labelname === "Transport") {
                                shortcode += `<strong>Adresse de transport</strong>:<span class="fieldvalue">[adresse_de_transport]</span><br/>`;
                            }
                        } else {
                            shortcode += `<strong>${block.labelname}</strong>:<span class="fieldvalue">[${labelNameSnakeCase}]</span><br/>`;
                        }

                        // Add "L'âge des enfants" field after "Nombre d'enfants"
                        if (block.labelname === "Nombre d'enfants") {
                            shortcode += `<strong>L'âge des enfants</strong>:<span class="fieldvalue">[age_des_enfants]</span><br/>`;
                        }

                        return shortcode;
                    })
                    .join("\n");
            }
            // Event delegation for dynamic elements
            blocksContainer.addEventListener("change", function(event) {
                const blockIndex = event.target.dataset.index;
                const blockData = blocksArray[blockIndex];
                if (event.target.classList.contains("fieldType")) {
                    blockData.typefield = event.target.value;
                    const optionBlock = event.target
                        .closest(".block")
                        .querySelector(".option-block");
                    const addOptionBtn = event.target
                        .closest(".block")
                        .querySelector(".addOption");
                    const multipleSelect = event.target
                        .closest(".block")
                        .querySelector(".multiple-select");

                    if (
                        event.target.value === "select" ||
                        event.target.value === "checkbox" ||
                        event.target.value === "radio"
                    ) {
                        optionBlock.style.display = "block";
                        multipleSelect.style.display = "none";
                        addOptionBtn.style.display = "block";
                    } else if (event.target.value === "rangetime") {
                        multipleSelect.style.display = "block";
                        optionBlock.style.display = "none";
                        addOptionBtn.style.display = "none";
                        blockData.options = []; // Clear options if not select, checkbox, or radio
                    } else {
                        optionBlock.style.display = "none";
                        addOptionBtn.style.display = "none";
                        multipleSelect.style.display = "none";
                        blockData.options = []; // Clear options if not select, checkbox, or radio
                    }
                } else if (event.target.classList.contains("fieldName")) {
                    blockData.labelname = event.target.value;
                } else if (
                    event.target.classList.contains("requiredYes") ||
                    event.target.classList.contains("requiredNo")
                ) {
                    blockData.required = event.target.value === "yes";
                }
            });

            blocksContainer.addEventListener("click", function(event) {
                const blockIndex = event.target.dataset.index;
                const blockData = blocksArray[blockIndex];
                // Add option button click event
                if (event.target.classList.contains("addOption")) {
                    const optionBlock = event.target
                        .closest(".block")
                        .querySelector(".option-block");
                    const optionItem = document.createElement("div");
                    optionItem.classList.add("option-item");
                    const optionIndex = blockData.options.length;
                    optionItem.innerHTML = `
                    <input type="text" class="option-input" placeholder="Option" data-block-index="${blockIndex}" data-option-index="${optionIndex}">
                    <button type="button" class="removeOption" data-block-index="${blockIndex}" data-option-index="${optionIndex}">Supprimer</button>
                `;
                    optionBlock.appendChild(optionItem);
                    blockData.options.push(""); // Add empty option to the options array
                }
                // Remove option button click event
                if (event.target.classList.contains("removeOption")) {
                    const blockIndex = event.target.dataset.blockIndex;
                    const optionIndex = event.target.dataset.optionIndex;
                    const blockData = blocksArray[blockIndex];
                    blockData.options.splice(optionIndex, 1);
                    event.target.closest(".option-item").remove();
                    updateOptionIndexes(blockIndex);
                }
                // Remove block button click event
                if (event.target.classList.contains("remove-block")) {
                    blocksArray.splice(blockIndex, 1);
                    event.target.closest(".block").remove();
                    updateBlocksIndexes();
                }
            });

            blocksContainer.addEventListener("input", function(event) {
                const blockIndex = event.target.dataset.blockIndex;
                const optionIndex = event.target.dataset.optionIndex;
                const blockData = blocksArray[blockIndex];
                if (event.target.classList.contains("option-input")) {
                    blockData.options[optionIndex] = event.target.value;
                }
            });

            function updateBlocksIndexes() {
                const blocks = blocksContainer.querySelectorAll(".block");
                blocks.forEach((block, index) => {
                    block.dataset.index = index;
                    const fields = block.querySelectorAll("[data-index]");
                    fields.forEach((field) => {
                        field.dataset.index = index;
                    });
                    const blockData = blocksArray[index];
                    updateOptionIndexes(index);
                });
            }

            function updateOptionIndexes(blockIndex) {
                const block = blocksContainer.querySelector(
                    `.block[data-index="${blockIndex}"]`
                );
                const optionItems = block.querySelectorAll(".option-item");
                optionItems.forEach((item, index) => {
                    item.querySelector(".option-input").dataset.optionIndex = index;
                    item.querySelector(".removeOption").dataset.optionIndex = index;
                });
            }
        });
    </script>
<?php
}

ob_end_flush();
