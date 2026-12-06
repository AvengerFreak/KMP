<?php

/**
 * @var \App\View\AppView $this
 * @var \App\Model\Entity\ActivityGroup $authorizationGroup
 */
?>
<?php $this->extend("/layout/TwitterBootstrap/dashboard");

echo $this->KMP->startBlock("title");
echo $this->KMP->getAppSetting("KMP.ShortSiteTitle") . ': Submit Award Recommendation';
$this->KMP->endBlock(); ?>

<div class="recommendations form content">
    <?= $this->Form->create($recommendation, [
        'id' => 'recommendation_form',
        'data-controller' => 'awards-rec-add',
        'data-awards-rec-add-public-profile-url-value' => $this->URL->build([
            'controller' => 'Members',
            'action' => 'PublicProfile',
            'plugin' => null
        ]),
        'data-action' => 'submit->awards-rec-add#submit',
        'data-awards-rec-add-award-list-url-value' => $this->URL->build(['controller' => 'Awards', 'action' => 'awardsByDomain', 'plugin' => "Awards"]),
        'data-awards-rec-add-all-awards-url-value' => $this->URL->build(['controller' => 'Awards', 'action' => 'allAwardsForSearch', 'plugin' => "Awards"]),
        'data-awards-rec-add-gatherings-url-value' => $this->URL->build(['controller' => 'Recommendations', 'action' => 'gatheringsForAward', 'plugin' => 'Awards'])
    ]) ?>
    <fieldset>
        <legend><?= $this->element('backButton') ?> <?= __('Submit Award Recommendation') ?></legend>
        <?php
        $url = $this->Url->build([
            'controller' => 'Members',
            'action' => 'AutoComplete',
            'plugin' => null
        ]);
        echo $this->KMP->autoCompleteControl(
            $this->Form,
            'member_sca_name',
            'member_public_id',
            $url,
            "Recommendation For",
            true,
            true,
        3,
        [
            'data-awards-rec-add-target' => 'scaMember',
            'data-action' => 'autocomplete.change->awards-rec-add#loadScaMemberInfo ready->awards-rec-add#acConnected'
        ]
    );
        echo $this->Form->control('not_found', [
            'type' => 'checkbox',
            'label' => "Name not registered in " . $this->KMP->getAppSetting("KMP.ShortSiteTitle") . " database",
            "id" => "recommendation__not_found",
            "value" => "on",
            "disabled" => true,
            "data-awards-rec-add-target" => "notFound"
        ]); ?>
        <div class="row mb-2" data-awards-rec-add-target="externalLinks"></div>
        <?php
        echo $this->KMP->comboBoxControl(
            $this->Form,
            'branch_name',
            'branch_id',
            $branches,
            "Member Of",
            false,
            false,
            [
                'data-awards-rec-add-target' => 'branch',
                'data-action' => 'ready->awards-rec-add#acConnected'
            ]
        );
        ?>

        <!-- Unified award search with domain filter -->
        <div class="mb-3">
            <label class="form-label" for="award_search">Find an Award</label>
            <div class="dropdown">
                <div class="input-group flex-nowrap">
                    <select
                        class="form-select"
                        style="max-width: 180px;"
                        id="award_domain_filter"
                        data-awards-rec-add-target="domainFilter"
                        data-action="change->awards-rec-add#onDomainFilterChange"
                        aria-label="Filter by award domain"
                    >
                        <option value="">All Domains</option>
                        <?php foreach ($awardsDomains as $domainId => $domainName): ?>
                            <option value="<?= $domainId ?>"><?= h($domainName) ?></option>
                        <?php endforeach; ?>
                    </select>
                    <input
                        type="text"
                        class="form-control"
                        id="award_search"
                        placeholder="Search awards by name..."
                        data-awards-rec-add-target="searchInput"
                        data-action="keyup->awards-rec-add#onSearchInput keydown->awards-rec-add#handleSearchKeydown"
                        autocomplete="off"
                        aria-label="Search awards"
                    />
                    <button
                        class="btn btn-outline-secondary"
                        type="button"
                        id="clear-search"
                        data-action="click->awards-rec-add#clearSearch"
                        aria-label="Clear search"
                    >
                        <i class="fa-solid fa-xmark"></i>
                    </button>
                </div>
                <div
                    id="award-search-results"
                    data-awards-rec-add-target="awardDescriptions"
                    role="listbox"
                    aria-label="Award search results"
                ></div>
            </div>
            <small class="form-text text-muted">
                Select a domain to filter, or search by name across all awards
            </small>
        </div>

        <?php
        // Hidden domain field for form submission
        echo $this->Form->hidden('domain_id', [
            'data-awards-rec-add-target' => 'hiddenDomainId',
        ]);
        // Hidden award field populated by search selection
        echo $this->Form->hidden('award_id', [
            'data-awards-rec-add-target' => 'award',
        ]);
        echo $this->KMP->comboBoxControl(
            $this->Form,
            'specialty',
            'specialty_hidden',
            ["Select Award First" => "Select Award First"],
            "Specialty",
            true,
            true,
            [
                'data-awards-rec-add-target' => 'specialty',
                'data-action' => 'ready->awards-rec-add#acConnected'
            ]
        );
        echo $this->Form->control('reason', [
            'type' => 'textarea',
            'id' => 'recommendation_reason',
            'required' => true,
            'label' => 'Reason for Recommendation',
            'data-awards-rec-add-target' => 'reason'
        ]);
        ?>
        <div data-awards-rec-add-target="gatherings">
            <?php
            echo $this->Form->control('gatherings._ids', [
                'label' => 'Gatherings/Events They May Attend:',
                "type" => "select",
                "multiple" => "checkbox",
                'options' => $gatherings
            ]);
            ?>
        </div>
    </fieldset>
    <?= $this->Form->button(__('Submit'), ["id" => 'recommendation_submit', 'class' => 'btn-primary']) ?>
    <?= $this->Form->end() ?>
</div>
